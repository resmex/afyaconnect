(function () {
    'use strict';
    const cfg = window.AfyaNearbyConfig;
    if (!cfg || !window.google?.maps) return;

    const els = {
        search: document.getElementById('nearby-search'), suggestions: document.getElementById('facility-suggestions'),
        type: document.getElementById('type-select'), radius: document.getElementById('radius-slider'),
        radiusText: document.getElementById('radius-display'), reset: document.getElementById('reset-btn'),
        status: document.getElementById('status-text'), results: document.getElementById('facility-results'),
        searchArea: document.getElementById('search-area-btn'),
    };
    const map = new google.maps.Map(document.getElementById('nearby-map'), {
        center: cfg.defaultCenter, zoom: 12, minZoom: 7, maxZoom: 19,
        mapTypeControl: false, streetViewControl: false, fullscreenControl: true,
        clickableIcons: false,
    });
    let facilities = [], visible = [], markers = [], selectedId = null, selectedCard = null;
    let loading = false, activeSuggestion = -1, suggestionRows = [], debounceTimer = null, selectedSource = 'all';
    let suppressMoveNotice = true, initialFitDone = false, searchOrigin = {...cfg.defaultCenter};
    let loadedRadius = 0, loadedOrigin = null, loadedType = 'all';
    const info = new google.maps.InfoWindow();
    const placesDetails = new google.maps.places.PlacesService(map);
    const originMarker = new google.maps.Marker({
        map, position: cfg.defaultCenter, title: 'Search centre', zIndex: 200,
        icon: {path:google.maps.SymbolPath.CIRCLE,scale:8,fillColor:'#2563eb',fillOpacity:1,strokeColor:'#fff',strokeWeight:3},
    });
    AfyaDirs.configure({_map: map}, () => searchOrigin.lat, () => searchOrigin.lng);

    const escapeHtml = value => { const d=document.createElement('div'); d.textContent=value || ''; return d.innerHTML; };
    const normalize = value => String(value || '').toLowerCase().trim();
    const validPhone = value => /^\+?[0-9][0-9\s().-]{6,}$/.test(String(value || '').trim());
    const idOf = f => String(f.id);
    const typeLabel = type => ({laboratory:'Laboratory',dental:'Dental care',eye:'Eye care',home_nursing:'Home nursing'}[type] || (type ? type[0].toUpperCase()+type.slice(1) : 'Facility'));
    const searchable = f => normalize([f.name,f.type,f.address,...(f.services||[])].join(' '));

    function loadingState() {
        els.status.textContent = 'Loading facilities in this area…';
        els.results.innerHTML = '<div class="skeleton"></div><div class="skeleton"></div><div class="skeleton"></div>';
    }
    function emptyState(message) {
        els.results.innerHTML = `<div class="empty-state"><div>${escapeHtml(message)}</div><button type="button" class="btn-outline" id="increase-radius">Increase radius</button></div>`;
        document.getElementById('increase-radius')?.addEventListener('click', () => {
            els.radius.value = Math.min(30, Number(els.radius.value) + 5); updateRadius(); loadFacilities(false);
        });
    }
    async function loadFacilities(fitResults, useMapCenter = false) {
        if (loading) return;
        loading = true; loadingState(); els.searchArea.style.display = 'none';
        if (useMapCenter) {
            const center = map.getCenter();
            searchOrigin = {lat:center.lat(), lng:center.lng()};
        }
        originMarker.setPosition(searchOrigin);
        const params = new URLSearchParams({lat:searchOrigin.lat,lng:searchOrigin.lng,radius:els.radius.value,type:els.type.value});
        try {
            const dbPromise = fetch(`${cfg.searchUrl}?${params}`, {headers:{Accept:'application/json'}}).then(r=>{if(!r.ok)throw new Error('Request failed');return r.json();});
            const [data,mapRows] = await Promise.all([dbPromise,loadGoogleFacilities(searchOrigin,Number(els.radius.value)*1000,els.type.value)]);
            const dbRows = Array.isArray(data.facilities) ? data.facilities.filter(f=>f.latitude&&f.longitude).map(f=>({...f,source:'registered'})) : [];
            const dedupedMap = mapRows.filter(g=>!dbRows.some(d=>haversine(Number(g.latitude),Number(g.longitude),Number(d.latitude),Number(d.longitude))<0.12));
            const sameOrigin = loadedOrigin && haversine(loadedOrigin.lat,loadedOrigin.lng,searchOrigin.lat,searchOrigin.lng)<0.1;
            const canAccumulate = sameOrigin && Number(els.radius.value)>=loadedRadius && els.type.value===loadedType;
            const combined = canAccumulate ? [...facilities,...dbRows,...dedupedMap] : [...dbRows,...dedupedMap];
            const unique = new Map(); combined.forEach(f=>unique.set(idOf(f),f)); facilities=[...unique.values()];
            facilities.forEach(f=>{
                f.straight_line_km=haversine(searchOrigin.lat,searchOrigin.lng,Number(f.latitude),Number(f.longitude));
                f.distance_km=f.straight_line_km;
            });
            loadedRadius=Math.max(canAccumulate?loadedRadius:0,Number(els.radius.value)); loadedOrigin={...searchOrigin}; loadedType=els.type.value;
            render();
            if (fitResults && facilities.length) fitToResults(facilities);
            updateDrivingDistances(facilities.slice(0, 25));
        } catch (_) {
            facilities = []; clearMarkers(); els.status.textContent = 'Facilities could not be loaded. Please try again.';
            emptyState('No facilities found within this area. Increase the radius or search another area.');
        } finally { loading = false; }
    }
    function loadGoogleFacilities(center,radius,type) {
        const requests = type==='all'
            ? [{type:'hospital'},{type:'doctor'},{type:'pharmacy'},{type:'dentist',resultType:'dental'},{keyword:'medical laboratory diagnostic lab',resultType:'laboratory'},{keyword:'health clinic medical centre',resultType:'clinic'},{keyword:'physiotherapy rehabilitation clinic',resultType:'clinic'}]
            : type==='laboratory'
                ? [{keyword:'medical laboratory diagnostic lab',resultType:'laboratory'}]
                : type==='eye'
                    ? [{type:'doctor',keyword:'eye clinic ophthalmologist',resultType:'eye'}]
                    : [{type:({clinic:'doctor',dental:'dentist'}[type]||type)}];
        return Promise.all(requests.map(({resultType,...request})=>AfyaGoogleMaps.placeSearch({_map:map},{location:center,radius,...request}).then(rows=>rows.map(place=>({place,resultType}))).catch(()=>[])))
            .then(groups=>{const unique=new Map();groups.flat().forEach(row=>unique.set(row.place.place_id,row));return [...unique.values()].map(({place:p,resultType})=>{
                const location=p.geometry.location, mappedType=p.types?.includes('pharmacy')?'pharmacy':p.types?.includes('hospital')?'hospital':p.types?.includes('dentist')?'dental':p.types?.includes('medical_lab')?'laboratory':'clinic';
                return {id:`google-${p.place_id}`,db_id:null,name:p.name,type:resultType||mappedType,address:p.vicinity||'',phone:null,latitude:location.lat(),longitude:location.lng(),rating:p.rating||0,is_verified:false,distance_km:Math.round(haversine(center.lat,center.lng,location.lat(),location.lng())*10)/10,source:'google',services:[],open_now:p.opening_hours?.isOpen?.()??null};
            });});
    }
    function haversine(lat1,lng1,lat2,lng2){const R=6371,dLat=(lat2-lat1)*Math.PI/180,dLng=(lng2-lng1)*Math.PI/180,a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));}
    function updateDrivingDistances(rows) {
        if (!rows.length || typeof google.maps.DistanceMatrixService !== 'function') return;
        const originAtRequest = {...searchOrigin};
        new google.maps.DistanceMatrixService().getDistanceMatrix({
            origins: [originAtRequest],
            destinations: rows.map(f => ({lat:Number(f.latitude), lng:Number(f.longitude)})),
            travelMode: google.maps.TravelMode.DRIVING,
            unitSystem: google.maps.UnitSystem.METRIC,
        }, (response, status) => {
            if (status !== 'OK' || haversine(originAtRequest.lat, originAtRequest.lng, searchOrigin.lat, searchOrigin.lng) > 0.01) return;
            const elements = response?.rows?.[0]?.elements || [];
            rows.forEach((facility, index) => {
                const metres = elements[index]?.distance?.value;
                if (elements[index]?.status === 'OK' && Number.isFinite(metres)) {
                    facility.distance_km = metres / 1000;
                    facility.distance_basis = 'driving';
                }
            });
            render();
        });
    }
    function formatDistance(value){const km=Number(value);if(!Number.isFinite(km))return '';if(km<0.05)return '< 50 m away';if(km<1)return `≈ ${Math.max(50,Math.round(km*1000/10)*10)} m away`;return `≈ ${km.toFixed(1)} km away`;}
    function inBounds(f, bounds) { return !bounds || bounds.contains({lat:Number(f.latitude),lng:Number(f.longitude)}); }
    function score(f, query) {
        const name=normalize(f.name), address=normalize(f.address), q=normalize(query);
        let value = 0;
        if (q && name === q) value += 10000;
        else if (q && name.startsWith(q)) value += 5000;
        else if (q && name.includes(q)) value += 2500;
        if (q && address.includes(q)) value += 700;
        if (f.is_verified) value += 250;
        value += Number(f.rating || 0) * 20;
        value -= Number(f.distance_km || 999) * (q ? 5 : 1000);
        return value;
    }
    function currentResults() {
        const rawQuery=normalize(els.search.value), q=rawQuery.length>=2?rawQuery:'', bounds=map.getBounds(), type=els.type.value, radius=Number(els.radius.value);
        return facilities.filter(f => (q||inBounds(f,bounds)) && Number(f.straight_line_km ?? f.distance_km)<=radius && (type==='all'||f.type===type) && (selectedSource==='all'||f.source===selectedSource) && (!q||searchable(f).includes(q)))
            .sort((a,b) => q
                ? score(b,q)-score(a,q)
                : (Number(a.distance_km??999)-Number(b.distance_km??999))
                    || (Number(b.is_verified)-Number(a.is_verified))
                    || (Number(b.rating||0)-Number(a.rating||0)));
    }
    function render() {
        visible = currentResults(); renderMarkers(visible); renderCards(visible);
        const query=normalize(els.search.value);
        if(query.length>=2&&visible.length){const nearest=visible[0];els.status.textContent=visible.length===1?`${nearest.name} is ${formatDistance(nearest.distance_km)} from your selected location.`:`${visible.length} matches. Nearest: ${nearest.name}, ${formatDistance(nearest.distance_km)}.`;}
        else els.status.textContent = visible.length ? `${visible.length} facilit${visible.length===1?'y':'ies'} within ${els.radius.value} km.` : '';
        if (!visible.length) emptyState('No facilities found within this area. Increase the radius or search another area.');
    }
    function clearMarkers() { markers.forEach(m => m.setMap(null)); markers=[]; info.close(); }
    function markerIcon(selected, muted) {
        const color=selected?'#15803d':(muted?'#86efac':'#22c55e'),opacity=muted?'.58':'1';
        const svg=`<svg xmlns="http://www.w3.org/2000/svg" width="30" height="38" viewBox="0 0 30 38"><path fill="${color}" fill-opacity="${opacity}" stroke="white" stroke-width="2" d="M15 1C7.4 1 1.5 6.8 1.5 14.2 1.5 24.1 15 36.5 15 36.5s13.5-12.4 13.5-22.3C28.5 6.8 22.6 1 15 1Z"/><path fill="white" d="M12.5 7.5h5v4h4v5h-4v4h-5v-4h-4v-5h4z"/></svg>`;
        return {url:'data:image/svg+xml;charset=UTF-8,'+encodeURIComponent(svg),scaledSize:new google.maps.Size(selected?32:28,selected?41:36),anchor:new google.maps.Point(selected?16:14,selected?41:36)};
    }
    function renderMarkers(rows) {
        clearMarkers();
        let shown=rows.slice(0,5);
        const selected=selectedId?rows.find(f=>idOf(f)===selectedId):null;
        if(selected&&!shown.some(f=>idOf(f)===selectedId))shown=[...shown.slice(0,4),selected];
        shown.forEach(f => {
            const selected=idOf(f)===selectedId;
            const marker=new google.maps.Marker({map,position:{lat:Number(f.latitude),lng:Number(f.longitude)},title:f.name,icon:markerIcon(selected,selectedId&&!selected),zIndex:selected?100:10});
            marker.facilityId=idOf(f); marker.addListener('click',()=>selectFacility(f,true)); markers.push(marker);
        });
    }
    function fitToResults(rows) {
        const bounds=new google.maps.LatLngBounds(); rows.slice(0,5).forEach(f=>bounds.extend({lat:Number(f.latitude),lng:Number(f.longitude)}));
        suppressMoveNotice=true; map.fitBounds(bounds,60);
        google.maps.event.addListenerOnce(map,'idle',()=>{if(map.getZoom()<11)map.setZoom(11);if(map.getZoom()>13)map.setZoom(13);suppressMoveNotice=false;render();});
        initialFitDone=true;
    }
    function facilityPopup(f) { return `<div style="max-width:220px"><b>${escapeHtml(f.name)}</b><div style="font-size:12px;color:#6b7280;margin-top:3px">${escapeHtml(f.address||typeLabel(f.type))}</div></div>`; }
    function selectFacility(f, scroll) {
        AfyaDirs.clear();
        document.querySelectorAll('.more-menu.open').forEach(menu=>menu.classList.remove('open'));
        selectedId=idOf(f); selectedCard=document.querySelector(`[data-facility-id="${CSS.escape(selectedId)}"]`);
        document.querySelectorAll('.fac-card.selected').forEach(c=>c.classList.remove('selected')); selectedCard?.classList.add('selected');
        suppressMoveNotice=true; map.panTo({lat:Number(f.latitude),lng:Number(f.longitude)}); if(map.getZoom()<16)map.setZoom(16);
        renderMarkers(currentResults());
        const marker=markers.find(m=>m.facilityId===selectedId); if(marker)info.setContent(facilityPopup(f)),info.open({map,anchor:marker});
        if(scroll) selectedCard?.scrollIntoView({behavior:'smooth',block:'center'});
        setTimeout(()=>{suppressMoveNotice=false;},300);
    }
    function renderCards(rows) {
        if (!rows.length) return;
        els.results.innerHTML='';
        rows.slice(0,50).forEach(f=>{
            const card=document.createElement('article'); card.className='fac-card'+(idOf(f)===selectedId?' selected':''); card.dataset.facilityId=idOf(f);
            const phone=validPhone(f.phone), open=f.open_now===true?'Open':(f.open_now===false?'Closed':''),source=f.source==='google'?'<span class="map-source">Map result</span>':'',trust=f.is_verified?'<span class="fac-trust">✓ Verified</span>':(Number(f.rating)>0?`<span class="fac-trust fac-rating">★ ${Number(f.rating).toFixed(1)}</span>`:'<span class="fac-trust" style="color:#9ca3af">Not rated</span>');
            card.innerHTML=`<div class="fac-head"><div class="fac-name">${escapeHtml(f.name)}</div>${trust}</div><div class="fac-meta"><span class="fac-type">${escapeHtml(typeLabel(f.type))}</span> · ${formatDistance(f.distance_km)}${open?` · ${open}`:''}${source?` · ${source}`:''}${phone?' · Phone available':''}</div><div class="fac-address">${escapeHtml(f.address||'Address not provided')}</div><div class="fac-actions">${phone?`<a class="btn-outline" href="tel:${escapeHtml(f.phone)}">Call</a>`:'<button class="btn-outline call-lookup" type="button">Call</button>'}<button class="btn-outline direction-btn" type="button">Start directions</button><a class="btn-outline book-btn" href="${escapeHtml(cfg.appointmentUrl)}">Book</a></div>`;
            card.addEventListener('click',e=>{if(e.target.closest('a,button,.more-menu'))return;selectFacility(f,false);});
            card.querySelector('.direction-btn').addEventListener('click',e=>{e.stopPropagation();selectFacility(f,false);AfyaDirs.go(Number(f.latitude),Number(f.longitude),f.name,e.currentTarget);});
            card.querySelector('.call-lookup')?.addEventListener('click',e=>{
                e.stopPropagation(); const button=e.currentTarget;
                if(f.source!=='google'){button.textContent='No phone';setTimeout(()=>button.textContent='Call',1400);return;}
                button.disabled=true;button.textContent='Finding…';
                placesDetails.getDetails({placeId:String(f.id).replace(/^google-/,''),fields:['formatted_phone_number','international_phone_number']},(place,status)=>{
                    button.disabled=false;const number=place?.international_phone_number||place?.formatted_phone_number;
                    if(status===google.maps.places.PlacesServiceStatus.OK&&validPhone(number)){f.phone=number;window.location.href=`tel:${number}`;button.textContent='Call';}
                    else{button.textContent='No phone';setTimeout(()=>button.textContent='Call',1400);}
                });
            });
            if(phone&&matchMedia('(pointer:fine)').matches){const call=card.querySelector('a[href^="tel:"]');call.title='Click to call. Right-click to copy the phone number.';call.addEventListener('contextmenu',e=>{e.preventDefault();navigator.clipboard?.writeText(f.phone);call.textContent='Copied';setTimeout(()=>call.textContent='Call',1200);});}
            els.results.appendChild(card);
        });
    }
    function suggestionRank(f,q){const name=normalize(f.name),address=normalize(f.address);return (name===q?10000:name.startsWith(q)?6000:name.includes(q)?3000:0)+(f.is_verified?500:0)+(address.includes(q)?800:0)-Number(f.distance_km||999);}
    function highlight(text,q){const safe=escapeHtml(text);if(!q)return safe;return safe.replace(new RegExp(`(${q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')})`,'ig'),'<mark>$1</mark>');}
    function updateSuggestions(){const q=normalize(els.search.value),radius=Number(els.radius.value),type=els.type.value;activeSuggestion=-1;if(q.length<2){closeSuggestions();return;}suggestionRows=facilities.filter(f=>Number(f.straight_line_km??f.distance_km)<=radius&&(type==='all'||f.type===type)&&(selectedSource==='all'||f.source===selectedSource)&&searchable(f).includes(q)).sort((a,b)=>suggestionRank(b,q)-suggestionRank(a,q)).slice(0,6);els.suggestions.style.display='block';if(!suggestionRows.length){els.suggestions.innerHTML='<div class="suggestion"><div class="suggestion-meta">No matching nearby facility found.</div></div>';return;}els.suggestions.innerHTML=suggestionRows.map((f,i)=>`<button class="suggestion" type="button" data-index="${i}" role="option"><div class="suggestion-title">${highlight(f.name,q)}</div><div class="suggestion-meta">${escapeHtml(typeLabel(f.type))} · ${highlight(f.address||'Address not provided',q)}${f.distance_km!=null?` · ${formatDistance(f.distance_km)}`:''}</div></button>`).join('');els.suggestions.querySelectorAll('[data-index]').forEach(b=>b.addEventListener('click',()=>chooseSuggestion(Number(b.dataset.index))));}
    function closeSuggestions(){els.suggestions.style.display='none';els.suggestions.innerHTML='';suggestionRows=[];activeSuggestion=-1;}
    function chooseSuggestion(index){const f=suggestionRows[index];if(!f)return;els.search.value=f.name;closeSuggestions();render();requestAnimationFrame(()=>selectFacility(f,true));}
    function moveSuggestion(delta){if(!suggestionRows.length)return;activeSuggestion=(activeSuggestion+delta+suggestionRows.length)%suggestionRows.length;els.suggestions.querySelectorAll('.suggestion').forEach((e,i)=>e.classList.toggle('active',i===activeSuggestion));}
    function updateRadius(){els.radiusText.textContent=`${els.radius.value} km`;}

    els.search.addEventListener('input',()=>{clearTimeout(debounceTimer);debounceTimer=setTimeout(()=>{updateSuggestions();render();if(normalize(els.search.value).length>=2&&visible.length)fitToResults(visible);},300);});
    els.search.addEventListener('keydown',e=>{if(e.key==='ArrowDown'){e.preventDefault();moveSuggestion(1);}else if(e.key==='ArrowUp'){e.preventDefault();moveSuggestion(-1);}else if(e.key==='Enter'&&activeSuggestion>=0){e.preventDefault();chooseSuggestion(activeSuggestion);}else if(e.key==='Escape')closeSuggestions();});
    els.type.addEventListener('change',()=>{loadedRadius=0;loadFacilities(true);});
    els.radius.addEventListener('input',updateRadius); els.radius.addEventListener('change',()=>loadFacilities(true));
    document.querySelectorAll('.source-btn').forEach(button=>button.addEventListener('click',()=>{document.querySelectorAll('.source-btn').forEach(b=>b.classList.remove('active'));button.classList.add('active');selectedSource=button.dataset.source;render();}));
    els.reset.addEventListener('click',()=>{els.search.value='';els.type.value='all';els.radius.value='5';selectedSource='all';document.querySelectorAll('.source-btn').forEach(b=>b.classList.toggle('active',b.dataset.source==='all'));updateRadius();selectedId=null;closeSuggestions();loadFacilities(true);});
    els.searchArea.addEventListener('click',()=>{loadedRadius=0;loadedOrigin=null;facilities=[];loadFacilities(false,true);});
    map.addListener('zoom_changed',()=>{if(!loading)renderMarkers(currentResults());});
    map.addListener('dragstart',()=>{if(!suppressMoveNotice)els.searchArea.style.display='block';});
    map.addListener('idle',()=>{if(initialFitDone&&!suppressMoveNotice)render();});
    document.addEventListener('click',e=>{if(!e.target.closest('.search-wrap'))closeSuggestions();if(!e.target.closest('.more-wrap'))document.querySelectorAll('.more-menu.open').forEach(m=>m.classList.remove('open'));});

    function loadFromCurrentLocation() {
        if (!navigator.geolocation) {
            loadFacilities(true);
            return;
        }

        els.status.textContent = 'Detecting your current location…';
        navigator.geolocation.getCurrentPosition(position => {
            const lat = Number(position.coords.latitude), lng = Number(position.coords.longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180) {
                loadFacilities(true);
                return;
            }
            searchOrigin = {lat, lng};
            suppressMoveNotice = true;
            google.maps.event.addListenerOnce(map, 'idle', () => {
                suppressMoveNotice = false;
                loadFacilities(true);
            });
            map.setCenter(searchOrigin);
            map.setZoom(14);
            originMarker.setPosition(searchOrigin);
        }, () => loadFacilities(true), {
            enableHighAccuracy: true,
            timeout: 12000,
            maximumAge: 60000,
        });
    }

    updateRadius();
    google.maps.event.addListenerOnce(map,'idle',loadFromCurrentLocation);
})();
