<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ballo Services — Agence Digitale</title>
  <meta name="description" content="Ballo Services — Conception web, design, impression et marketing digital. Devis en ligne, avis clients et contact." />
  <style>
    :root{ --bg:#080b11; --card:#0e131a; --muted:#c7c7c7; --accent:#00eaff; --accent2:#9b00ff; }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter, system-ui, Arial;background:var(--bg);color:#e9eef2}
    a{color:inherit}
    .navbar{display:flex;justify-content:space-between;align-items:center;padding:18px 40px;background:rgba(5,8,12,0.5);backdrop-filter:blur(6px)}
    .logo{display:flex;align-items:center;gap:12px}
    .logo-badge{width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;color:#031018;font-weight:800}
    nav a{margin-left:18px;opacity:.95}
    .hero{padding:80px 24px 40px;text-align:center}
    .hero h1{font-size:48px;margin:0 0 12px}
    .hero p{max-width:820px;margin:0 auto;color:var(--muted)}
    .services-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px;padding:40px}
    .card{background:var(--card);padding:22px;border-radius:14px;border:1px solid rgba(255,255,255,0.03);transition:transform .28s}
    .card:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(0,234,255,0.08)}
    .card h3{color:var(--accent);margin:0 0 10px}
    .btn{display:inline-block;padding:10px 14px;border-radius:10px;background:linear-gradient(90deg,var(--accent),var(--accent2));color:#02121a;text-decoration:none;font-weight:700;border:none;cursor:pointer}
    .devis-section{display:flex;gap:28px;flex-wrap:wrap;padding:40px;border-radius:12px}
    .panel{flex:1;min-width:320px}
    .panel .list-item{display:flex;align-items:center;justify-content:space-between;padding:12px;border-radius:10px;border:1px solid rgba(255,255,255,0.02);margin-bottom:10px}
    #reviews-list{max-width:900px;margin:20px auto}
    .review{background:#0b0f13;padding:14px;border-radius:10px;margin-bottom:12px;border:1px solid rgba(255,255,255,0.02)}
    footer{padding:40px 24px;background:#050506;border-top:1px solid rgba(255,255,255,0.02);margin-top:50px}
    .footer-grid{display:flex;gap:30px;flex-wrap:wrap;justify-content:center}
    .socials{display:flex;gap:12px}
    .icon{width:36px;height:36px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center}
    @media(max-width:720px){.hero h1{font-size:32px}.navbar{padding:12px 16px}.hero{padding:40px 16px}}
    .muted{color:var(--muted)}
  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <div class="logo-badge">B</div>
      <div><div style="font-weight:800">Ballo Services</div><div style="font-size:12px;color:var(--muted)">Solutions Digitales</div></div>
    </div>
    <nav><a href="#home">Accueil</a><a href="#services">Services</a><a href="#devis">Devis</a><a href="#avis">Avis</a><a href="#contact">Contact</a></nav>
  </header>

  <main>
    <section id="home" class="hero">
      <h1>Solutions <span style="color:var(--accent)">Digitales</span> Complètes</h1>
      <p>De l'idée à la réalisation — conception web, branding, impression pro et marketing digital. Utilisez le calculateur de devis et partagez votre expérience.</p>
    </section>

    <section id="services">
      <div style="padding:0 40px">
        <div class="services-grid" id="servicesGrid"></div>
      </div>
    </section>

    <section id="devis" style="padding:20px 40px">
      <h2 style="text-align:center;color:var(--accent);margin-bottom:18px">Sélectionnez vos services</h2>
      <div class="devis-section">
        <div class="panel card">
          <div id="service-list"></div>
          <div style="margin-top:8px;display:flex;gap:8px;">
            <button class="btn" onclick="selectAll(true)">Tout sélectionner</button>
            <button class="btn" style="background:transparent;color:var(--accent);border:1px solid rgba(0,234,255,0.12);" onclick="selectAll(false)">Tout décocher</button>
          </div>
        </div>

        <div class="panel card">
          <h3>Votre Devis</h3>
          <input id="clientName" placeholder="Votre nom" style="width:100%;padding:10px;border-radius:8px;margin-bottom:8px;background:#071018;border:1px solid rgba(255,255,255,0.02);color:inherit">
          <textarea id="clientDesc" placeholder="Décrivez brièvement votre projet" style="width:100%;padding:10px;border-radius:8px;height:100px;background:#071018;border:1px solid rgba(255,255,255,0.02);color:inherit"></textarea>

          <p class="muted">Sous-total: <strong id="subtotal">0 FCFA</strong></p>
          <h3>Total estimé: <span style="color:var(--accent)" id="total">0 FCFA</span></h3>

          <div style="display:flex;gap:8px;margin-top:10px">
            <button class="btn" onclick="sendWhatsApp()">Envoyer via WhatsApp</button>
            <button class="btn" style="background:transparent;color:var(--accent);border:1px solid rgba(0,234,255,0.12);" onclick="downloadDevis()">Télécharger (JSON)</button>
          </div>
        </div>
      </div>
    </section>

    <section id="avis" style="padding:20px 40px">
      <h2 style="text-align:center;color:var(--accent);">Avis et Évaluations</h2>
      <div id="reviews-list" class="card" style="padding:18px"></div>

      <div style="max-width:700px;margin:14px auto;text-align:center">
        <input id="revName" placeholder="Votre nom" style="width:100%;padding:10px;border-radius:8px;margin-bottom:8px;background:#071018;border:1px solid rgba(255,255,255,0.02)">
        <textarea id="revText" placeholder="Votre expérience..." style="width:100%;padding:10px;border-radius:8px;height:100px;background:#071018;border:1px solid rgba(255,255,255,0.02)"></textarea>
        <div style="margin:8px 0">Note: <select id="revStars"><option value="5">⭐⭐⭐⭐⭐</option><option value="4">⭐⭐⭐⭐</option><option value="3">⭐⭐⭐</option><option value="2">⭐⭐</option><option value="1">⭐</option></select></div>
        <div style="display:flex;gap:8px;justify-content:center">
          <button class="btn" onclick="publishReview()">Publier</button>
          <button class="btn" style="background:transparent;color:var(--accent);border:1px solid rgba(0,234,255,0.12);" onclick="exportReviews()">Exporter avis</button>
        </div>
      </div>
    </section>

  </main>

  <footer id="contact">
    <div class="footer-grid">
      <div style="min-width:220px">
        <h3>Contact</h3>
        <p>📞 <a href="tel:+22375137083">+223 75137083</a></p>
        <p>📧 <a href="mailto:moussachackaballo@gmail.com">moussachackaballo@gmail.com</a></p>
        <p>📍 Banconi Razel</p>
      </div>
      <div style="min-width:220px">
        <h3>Réseaux sociaux</h3>
        <div class="socials">
          <a class="icon" href="#" title="Facebook" style="background:linear-gradient(90deg,#1877f2,#2d79ff);">
            <!-- SVG Facebook --> <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M14 9h2V6h-2c-1.1 0-2 .9-2 2v1H12v2h2v6h2v-6h2l.5-2H16v-1c0-.3.2-.5.5-.5H18V6h-2.5C13.7 6 12 7.7 12 10v1h2v-2z" fill="#fff"/></svg>
          </a>
          <a class="icon" href="#" title="TikTok" style="background:linear-gradient(90deg,#ff0050,#ff4f2a);">
            <!-- SVG TikTok --> <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M17 4h-1c0 2-1 3-3 3v5a4 4 0 1 1-4-4v-1c2 1 3 1 4 0V6a7 7 0 0 0 4-2v0z" fill="#fff"/></svg>
          </a>
        </div>
      </div>
      <div style="min-width:220px">
        <h3>Liens utiles</h3>
        <p><a href="#services">Nos services</a></p>
        <p><a href="#devis">Devis & Tarifs</a></p>
      </div>
    </div>
    <div style="text-align:center;margin-top:18px;color:var(--muted)">© <span id="year"></span> Ballo Services — Tous droits réservés</div>
  </footer>

  <button id="chatBtn" title="Chat" style="position:fixed;right:18px;bottom:18px;width:56px;height:56px;border-radius:999px;background:linear-gradient(90deg,var(--accent),var(--accent2));border:none;font-size:22px;box-shadow:0 8px 30px rgba(0,234,255,0.12);cursor:pointer">💬</button>
  <div id="chatPanel" style="position:fixed;right:18px;bottom:86px;width:320px;background:var(--card);border-radius:12px;padding:12px;display:none;box-shadow:0 12px 40px rgba(0,0,0,0.6)">
    <div style="display:flex;justify-content:space-between;align-items:center"><strong>Chat</strong><button onclick="toggleChat()" style="background:transparent;border:none;color:var(--muted);cursor:pointer">✕</button></div>
    <div id="chatArea" style="height:200px;overflow:auto;padding:8px;margin-top:8px;border-radius:8px;background:#071018;border:1px solid rgba(255,255,255,0.02)"></div>
    <div style="display:flex;gap:8px;margin-top:8px"><input id="chatInput" placeholder="Écrivez..." style="flex:1;padding:8px;border-radius:8px;background:#071018;border:1px solid rgba(255,255,255,0.02)"><button class="btn" onclick="sendChat()">Envoyer</button></div>
  </div>

  <script>
    const SERVICES = [
      {id:'logo', name:'Logo professionnel', price:50000, desc:'Logo vectoriel, 3 propositions, 2 révisions'},
      {id:'charte', name:'Charte graphique', price:100000, desc:'Palette, typographie, usage du logo'},
      {id:'flyer', name:'Flyer / Affiche', price:15000, desc:'Design recto/verso, impression non incluse'},
      {id:'cards', name:'Carte de visite (100 pcs)', price:25000, desc:'Papier 350g, pelliculage optionnel'},
      {id:'tshirt', name:'T-shirt personnalisé', price:5000, desc:'Sérigraphie ou impression numérique'},
      {id:'bache', name:'Bâche publicitaire (m²)', price:15000, desc:'Bâche PVC haute résistance'},
      {id:'site', name:'Site web vitrine', price:200000, desc:'Design responsive, 5 pages, SEO de base'},
      {id:'ecom', name:'Site e-commerce', price:400000, desc:'Catalogue, paiement, administration'},
      {id:'cam', name:'Installation caméra (unité)', price:75000, desc:'Fourniture & installation sur demande'},
      {id:'smm', name:'Gestion réseaux sociaux (mois)', price:100000, desc:'4 posts/semaine + community management'},
      {id:'etik', name:'Étiquettes (100 pcs)', price:20000, desc:'Autocollants imprimés'},
      {id:'cachet', name:'Cachet professionnel', price:10000, desc:'Cachet encreur sur mesure'}
    ];

    // render top cards
    const servicesGrid = document.getElementById('servicesGrid');
    SERVICES.forEach(s=>{
      const el = document.createElement('div'); el.className='card';
      el.innerHTML = `<h3>${s.name}</h3><p class='muted'>${s.desc}</p><p style='margin-top:10px;font-weight:700'>${s.price.toLocaleString('fr-FR')} FCFA</p><div style='margin-top:12px'><button class='btn' onclick="addToDevis('${s.id}')">Ajouter au devis</button></div>`;
      servicesGrid.appendChild(el);
    });

    // checklist
    const list = document.getElementById('service-list');
    SERVICES.forEach(s=>{
      const wrap = document.createElement('div'); wrap.className='list-item';
      wrap.innerHTML = `<div style='display:flex;align-items:center'><input type='checkbox' data-id='${s.id}' data-price='${s.price}' onchange='recalc()'><label>${s.name}<div style='font-size:12px;color:var(--muted)'>${s.desc}</div></label></div><div style='min-width:84px;text-align:right'>${s.price.toLocaleString('fr-FR')} FCFA</div>`;
      list.appendChild(wrap);
    });

    function addToDevis(id){ const el = document.querySelector(`#service-list input[data-id="${id}"]`); if(el) el.checked = true; recalc(); window.scrollTo({top:document.getElementById('devis').offsetTop-20,behavior:'smooth'}); }
    function selectAll(val){document.querySelectorAll('#service-list input').forEach(i=>i.checked=val);recalc();}
    function recalc(){
      const checks = [...document.querySelectorAll('#service-list input:checked')];
      const subtotal = checks.reduce((s,c)=>s+Number(c.dataset.price||0),0);
      document.getElementById('subtotal').innerText = subtotal.toLocaleString('fr-FR') + ' FCFA';
      document.getElementById('total').innerText = subtotal.toLocaleString('fr-FR') + ' FCFA';
      localStorage.setItem('lastDevis', JSON.stringify({items:checks.map(c=>c.dataset.id),name:document.getElementById('clientName').value,desc:document.getElementById('clientDesc').value,subtotal}));
    }

    function sendWhatsApp(){
      const name = document.getElementById('clientName').value || 'Client';
      const desc = document.getElementById('clientDesc').value || '';
      const items = [...document.querySelectorAll('#service-list input:checked')].map(c=>{
        const s = SERVICES.find(x=>x.id===c.dataset.id);
        return s?`${s.name} (${s.price.toLocaleString('fr-FR')} FCFA)`:'-';
      }).join('%0A');
      const subtotal = document.getElementById('subtotal').innerText;
      const text = `Devis Ballo Services%0AClient: ${encodeURIComponent(name)}%0A%0AServices:%0A${encodeURIComponent(items)}%0A%0ASous-total: ${encodeURIComponent(subtotal)}%0A%0ADescription: ${encodeURIComponent(desc)}`;
      const phone = '+22375137083';
      window.open(`https://wa.me/${phone.replace(/\\D/g,'')}?text=${text}`,'_blank');
    }

    function downloadDevis(){ const last = JSON.parse(localStorage.getItem('lastDevis')||'{}'); const blob = new Blob([JSON.stringify(last,null,2)],{type:'application/json'}); const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'devis_ballo_'+Date.now()+'.json'; a.click(); }

    // reviews
    function loadReviews(){ const r = JSON.parse(localStorage.getItem('reviews')||'[]'); const box = document.getElementById('reviews-list'); box.innerHTML = ''; r.forEach(rv=>{ const d = document.createElement('div'); d.className='review'; d.innerHTML = `<strong>${rv.name}</strong> <div style='color:var(--muted)'>${'⭐'.repeat(rv.stars)}</div><p style='margin-top:8px;color:var(--muted)'>${rv.text}</p>`; box.appendChild(d); }); }
    function publishReview(){ const name = document.getElementById('revName').value.trim(); const text = document.getElementById('revText').value.trim(); const stars = Number(document.getElementById('revStars').value); if(!name||!text) return alert('Veuillez remplir nom et message'); const arr = JSON.parse(localStorage.getItem('reviews')||'[]'); arr.unshift({name,text,stars,date:new Date().toISOString()}); localStorage.setItem('reviews',JSON.stringify(arr)); document.getElementById('revName').value='';document.getElementById('revText').value=''; loadReviews(); }
    function exportReviews(){ const arr = localStorage.getItem('reviews')||'[]'; const blob=new Blob([arr],{type:'application/json'}); const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download='reviews_ballo_'+Date.now()+'.json';a.click(); }

    // chat (local)
    const chatBtn = document.getElementById('chatBtn'); const chatPanel = document.getElementById('chatPanel');
    chatBtn.addEventListener('click',()=>{ chatPanel.style.display = chatPanel.style.display==='block'?'none':'block'; loadChat(); });
    function toggleChat(){ chatPanel.style.display='none'; }
    function sendChat(){ const input = document.getElementById('chatInput'); const text = input.value.trim(); if(!text) return; const arr = JSON.parse(localStorage.getItem('chat')||'[]'); arr.push({text,from:'user',date:new Date().toISOString()}); localStorage.setItem('chat',JSON.stringify(arr)); input.value=''; loadChat(); }
    function loadChat(){ const area = document.getElementById('chatArea'); const arr = JSON.parse(localStorage.getItem('chat')||'[]'); area.innerHTML=''; arr.forEach(m=>{ const e=document.createElement('div'); e.style.margin='6px 0'; e.style.padding='8px'; e.style.borderRadius='8px'; e.style.background=m.from==='user'?'linear-gradient(90deg,var(--accent),var(--accent2))':'#071018'; e.style.color=m.from==='user'?'#02121a':'var(--muted)'; e.innerText = m.text; area.appendChild(e); }); area.scrollTop = area.scrollHeight; }

    function exportAll(){ const dump = {reviews:JSON.parse(localStorage.getItem('reviews')||'[]'),chat:JSON.parse(localStorage.getItem('chat')||'[]'),lastDevis:JSON.parse(localStorage.getItem('lastDevis')||'{}')}; const blob=new Blob([JSON.stringify(dump,null,2)],{type:'application/json'}); const a=document.createElement('a'); a.href=URL.createObjectURL(blob); a.download='ballo_site_export_'+Date.now()+'.json'; a.click(); }

    document.getElementById('year').innerText = new Date().getFullYear();
    loadReviews();
    const last = JSON.parse(localStorage.getItem('lastDevis')||'null'); if(last && confirm('Restaurer le dernier devis enregistré ?')){ if(last.items) last.items.forEach(id=>{ const el = document.querySelector(`#service-list input[data-id="${id}"]`); if(el) el.checked=true; document.getElementById('clientName').value = last.name||''; document.getElementById('clientDesc').value = last.desc||''; recalc(); } ) }
  </script>
</body>
</html>
