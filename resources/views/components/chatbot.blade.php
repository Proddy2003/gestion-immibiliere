{{-- ════════════ CHATBOT JappoImmo (Sans API) ════════════ --}}
<style>
    .chatbot-btn {
        position:fixed;bottom:24px;right:24px;z-index:9999;
        width:58px;height:58px;border-radius:50%;border:none;
        background:linear-gradient(135deg,#1a6fc4,#17a876);
        color:#fff;font-size:1.4rem;cursor:pointer;
        box-shadow:0 4px 20px rgba(26,111,196,.45);
        display:flex;align-items:center;justify-content:center;
        transition:all .3s;
    }
    .chatbot-btn:hover { transform:scale(1.1);box-shadow:0 8px 32px rgba(26,111,196,.6) }
    .chatbot-btn .notif {
        position:absolute;top:-4px;right:-4px;
        width:18px;height:18px;background:#ef4444;border-radius:50%;
        font-size:.6rem;font-weight:700;color:#fff;
        display:flex;align-items:center;justify-content:center;
        border:2px solid #fff;animation:chatPulse 2s infinite;
    }
    @keyframes chatPulse { 0%,100%{transform:scale(1)}50%{transform:scale(1.2)} }

    .chatbot-window {
        position:fixed;bottom:96px;right:24px;z-index:9998;
        width:370px;height:560px;border-radius:1.25rem;overflow:hidden;
        background:#fff;box-shadow:0 20px 60px rgba(0,0,0,.18);
        display:none;flex-direction:column;border:1.5px solid #e5e7eb;
    }
    .chatbot-window.open { display:flex;animation:slideUp .3s ease }
    @keyframes slideUp { from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)} }

    .chat-header {
        background:linear-gradient(135deg,#1a6fc4,#17a876);
        padding:1rem 1.25rem;color:#fff;
        display:flex;align-items:center;gap:.75rem;flex-shrink:0;
    }
    .chat-header .avatar {
        width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,.2);
        display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;
        border:2px solid rgba(255,255,255,.3);
    }
    .chat-header .status { display:flex;align-items:center;gap:.4rem;font-size:.72rem;opacity:.85;margin-top:2px }
    .chat-header .dot { width:7px;height:7px;background:#6ee7b7;border-radius:50%;animation:chatPulse 2s infinite }

    .chat-messages {
        flex:1;overflow-y:auto;padding:1rem;
        display:flex;flex-direction:column;gap:.75rem;background:#f8f9fb;
    }
    .chat-messages::-webkit-scrollbar { width:4px }
    .chat-messages::-webkit-scrollbar-thumb { background:#e5e7eb;border-radius:4px }

    .msg { display:flex;gap:.5rem;max-width:90% }
    .msg.user { align-self:flex-end;flex-direction:row-reverse }
    .msg .bubble {
        padding:.65rem .9rem;border-radius:1rem;font-size:.855rem;line-height:1.55;
    }
    .msg.bot .bubble {
        background:#fff;color:#374151;border-radius:.25rem 1rem 1rem 1rem;
        box-shadow:0 1px 4px rgba(0,0,0,.08);border:1px solid #e5e7eb;
    }
    .msg.user .bubble {
        background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;
        border-radius:1rem 1rem .25rem 1rem;
    }
    .msg .bot-avatar {
        width:28px;height:28px;border-radius:50%;
        background:linear-gradient(135deg,#1a6fc4,#17a876);
        display:flex;align-items:center;justify-content:center;
        font-size:.62rem;font-weight:700;color:#fff;flex-shrink:0;align-self:flex-end;
    }
    .typing { display:flex;gap:4px;align-items:center;padding:.3rem 0 }
    .typing span {
        width:7px;height:7px;border-radius:50%;background:#9ca3af;
        animation:typeBounce 1.2s infinite;
    }
    .typing span:nth-child(2){animation-delay:.2s}
    .typing span:nth-child(3){animation-delay:.4s}
    @keyframes typeBounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}

    .chat-suggestions {
        padding:.5rem .875rem;background:#f8f9fb;
        display:flex;gap:.4rem;flex-wrap:wrap;flex-shrink:0;
        border-top:1px solid #f3f4f6;
    }
    .sugg-btn {
        background:#fff;border:1.5px solid #e5e7eb;border-radius:2rem;
        font-size:.7rem;font-weight:600;color:#374151;padding:.28rem .7rem;
        cursor:pointer;transition:all .2s;white-space:nowrap;
    }
    .sugg-btn:hover { border-color:#1a6fc4;color:#1a6fc4;background:#e8f2fd }

    .chat-input-area {
        padding:.75rem 1rem;background:#fff;border-top:1.5px solid #e5e7eb;
        display:flex;align-items:flex-end;gap:.5rem;flex-shrink:0;
    }
    .chat-input {
        flex:1;border:1.5px solid #e5e7eb;border-radius:.875rem;
        padding:.55rem .875rem;font-size:.875rem;outline:none;
        resize:none;max-height:100px;font-family:inherit;line-height:1.4;
        transition:border-color .2s;background:#f8f9fb;
    }
    .chat-input:focus { border-color:#1a6fc4;background:#fff }
    .send-btn {
        width:38px;height:38px;border-radius:50%;border:none;
        background:linear-gradient(135deg,#1a6fc4,#0d4f8f);
        color:#fff;cursor:pointer;display:flex;align-items:center;
        justify-content:center;flex-shrink:0;font-size:.9rem;
        transition:all .2s;box-shadow:0 2px 8px rgba(26,111,196,.3);
    }
    .send-btn:hover { transform:scale(1.1) }

    @media(max-width:480px){
        .chatbot-window{width:calc(100vw - 32px);right:16px;bottom:88px}
    }
</style>

{{-- Bouton --}}
<button class="chatbot-btn" onclick="toggleChat()" title="Assistant JappoImmo">
    <i class="bi bi-robot" id="chatIcon"></i>
    <span class="notif" id="chatNotif">1</span>
</button>

{{-- Fenêtre --}}
<div class="chatbot-window" id="chatbotWindow">
    <div class="chat-header">
        <div class="avatar"><i class="bi bi-robot"></i></div>
        <div class="flex-grow-1">
            <div class="fw-bold" style="font-size:.95rem">Assistant JappoImmo</div>
            <div class="status"><span class="dot"></span>En ligne — Répond instantanément</div>
        </div>
        <button onclick="toggleChat()"
                style="background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-x-lg" style="font-size:.85rem"></i>
        </button>
    </div>

    <div class="chat-messages" id="chatMessages">
        <div class="msg bot">
            <div class="bot-avatar">IA</div>
            <div class="bubble">
                👋 Bonjour et bienvenue sur <strong>JappoImmo</strong> !<br><br>
                Je suis votre assistant virtuel. Je peux vous aider à trouver un bien, vous expliquer nos services ou vous guider dans vos démarches.<br><br>
                Comment puis-je vous aider aujourd'hui ?
            </div>
        </div>
    </div>

    <div class="chat-suggestions" id="chatSugg">
        <button class="sugg-btn" onclick="sendSugg('Quels biens sont disponibles ?')">🏠 Biens dispo</button>
        <button class="sugg-btn" onclick="sendSugg('Comment faire une visite ?')">📅 Visites</button>
        <button class="sugg-btn" onclick="sendSugg('Comment créer un compte ?')">👤 Compte</button>
        <button class="sugg-btn" onclick="sendSugg('Quels sont vos prix ?')">💰 Prix</button>
        <button class="sugg-btn" onclick="sendSugg('Comment contacter JappoImmo ?')">📞 Contact</button>
    </div>

    <div class="chat-input-area">
        <textarea class="chat-input" id="chatInput" placeholder="Posez votre question..." rows="1"
                  onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMsg()}"
                  oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,100)+'px'"></textarea>
        <button class="send-btn" onclick="sendMsg()"><i class="bi bi-send-fill"></i></button>
    </div>
</div>

<script>
    // ══════════════════════════════════════════════════
    //  BASE DE CONNAISSANCES JappoImmo
    // ══════════════════════════════════════════════════
    const KB = [
        {
            keys: ['bonjour','salut','bonsoir','hello','coucou','hey'],
            reply: "👋 Bonjour ! Je suis l'assistant virtuel d'<strong>JappoImmo</strong>. Je suis là pour répondre à toutes vos questions sur nos biens et services. Comment puis-je vous aider ?"
        },
        {
            keys: ['bien','biens','disponible','annonce','annonces','appartement','villa','terrain','bureau','commerce','logement'],
            reply: "🏠 Nous proposons plusieurs types de biens :<br>• <strong>Appartements</strong> — F2, F3, F4 meublés ou vides<br>• <strong>Villas</strong> — avec jardin, piscine<br>• <strong>Terrains</strong> — viabilisés ou non<br>• <strong>Bureaux & Commerces</strong><br><br>Consultez nos <a href='/biens' style='color:#1a6fc4;font-weight:600'>annonces</a> pour voir les biens disponibles."
        },
        {
            keys: ['visite','visiter','rendez','rdv','voir le bien'],
            reply: "📅 Pour demander une visite :<br>1️⃣ <a href='/register' style='color:#1a6fc4;font-weight:600'>Créez un compte client</a><br>2️⃣ Trouvez le bien qui vous intéresse<br>3️⃣ Cliquez sur <strong>\"Demander une visite\"</strong><br>4️⃣ Choisissez votre date et heure<br>5️⃣ Notre agent confirmera sous 24h ✅"
        },
        {
            keys: ['compte','inscription','inscrire','register','créer un compte','rejoindre'],
            reply: "👤 Créer un compte sur JappoImmo est <strong>100% gratuit</strong> !<br><br>Choisissez votre profil :<br>• <strong>Client</strong> — cherche un bien à louer ou acheter<br>• <strong>Propriétaire</strong> — publie ses biens<br><br><a href='/register' style='color:#1a6fc4;font-weight:600'>👉 Créer mon compte maintenant</a>"
        },
        {
            keys: ['prix','tarif','coût','loyer','combien','fcfa'],
            reply: "💰 Les prix varient selon le type de bien et la localisation :<br>• <strong>Appartements</strong> : à partir de 150 000 FCFA/mois<br>• <strong>Villas</strong> : à partir de 400 000 FCFA/mois<br>• <strong>Terrains</strong> : à partir de 5 000 000 FCFA<br>• <strong>Bureaux</strong> : selon superficie<br><br>Consultez nos <a href='/biens' style='color:#1a6fc4;font-weight:600'>annonces</a> pour les prix exacts."
        },
        {
            keys: ['dakar','thiès','saly','mermoz','plateau','yoff','almadies','rufisque','pikine'],
            reply: "📍 Nous couvrons tout le <strong>Sénégal</strong> avec des biens dans les principales villes :<br>• Dakar (Plateau, Mermoz, Almadies, Yoff...)<br>• Thiès<br>• Saly<br>• Et bien d'autres régions<br><br>Utilisez le filtre <strong>\"Ville\"</strong> sur nos annonces pour cibler votre zone."
        },
        {
            keys: ['location','louer','loue'],
            reply: "🔑 Pour louer un bien sur JappoImmo :<br>1. Parcourez nos <a href='/biens?operation=location' style='color:#1a6fc4;font-weight:600'>annonces en location</a><br>2. Filtrez par ville, type et budget<br>3. Demandez une visite<br>4. Signez le contrat avec le propriétaire<br><br>Nous vérifions tous nos biens avant publication ✅"
        },
        {
            keys: ['vente','acheter','achat','acquérir'],
            reply: "🏡 Pour acheter un bien via JappoImmo :<br>1. Consultez nos <a href='/biens?operation=vente' style='color:#1a6fc4;font-weight:600'>biens en vente</a><br>2. Demandez une visite<br>3. Négociez avec le propriétaire<br>4. Notre agent vous accompagne jusqu'à la signature<br><br>Tous nos biens sont vérifiés et validés ✅"
        },
        {
            keys: ['proprietaire','publier','ajouter','mettre en vente','louer mon bien'],
            reply: "🏗️ Vous êtes propriétaire et souhaitez publier un bien ?<br><br>1. <a href='/register' style='color:#1a6fc4;font-weight:600'>Créez un compte Propriétaire</a><br>2. Ajoutez votre bien (photos, description, prix)<br>3. Un agent JappoImmo valide votre annonce<br>4. Votre bien est publié et visible par tous !<br><br>C'est simple, rapide et efficace 🚀"
        },
        {
            keys: ['agent','agence','équipe','staff'],
            reply: "👥 Notre équipe JappoImmo est disponible pour :<br>• Valider les biens des propriétaires<br>• Confirmer et gérer les visites<br>• Accompagner les transactions<br>• Gérer les paiements et la comptabilité<br><br>Agents et comptables sont formés et professionnels ✨"
        },
        {
            keys: ['contact','téléphone','email','adresse','joindre','appeler'],
            reply: "📞 Pour nous contacter :<br>• <strong>Email</strong> : contact@jappoimmo.sn<br>• <strong>Téléphone</strong> : +221 33 800 00 00<br>• <strong>Adresse</strong> : ISI Dakar, Sénégal<br>• <strong>Horaires</strong> : Lun–Ven 8h–18h, Sam 9h–13h<br><br><a href='/contact' style='color:#1a6fc4;font-weight:600'>📝 Envoyer un message via le formulaire</a>"
        },
        {
            keys: ['mobile','application','app','flutter','téléphone','android','ios'],
            reply: "📱 JappoImmo dispose d'une <strong>application mobile</strong> développée avec Flutter !<br><br>✅ Disponible sur Android et iOS<br>✅ Accès à toutes les annonces<br>✅ Demande de visite mobile<br>✅ Notifications en temps réel<br><br>L'application sera bientôt disponible en téléchargement 🚀"
        },
        {
            keys: ['favori','favoris','sauvegarder','enregistrer'],
            reply: "❤️ Vous pouvez sauvegarder vos biens favoris !<br><br>1. <a href='/login' style='color:#1a6fc4;font-weight:600'>Connectez-vous</a> à votre compte<br>2. Cliquez sur le ❤️ sur chaque bien qui vous intéresse<br>3. Retrouvez tous vos favoris dans votre espace client<br><br>Pratique pour comparer plusieurs biens !"
        },
        {
            keys: ['sécurité','sécurisé','confiance','fiable','arnaque','vérification'],
            reply: "🛡️ Sur JappoImmo, votre sécurité est notre priorité :<br>• Tous les biens sont <strong>vérifiés et validés</strong> par nos agents<br>• Les propriétaires sont <strong>identifiés</strong><br>• Les transactions sont <strong>sécurisées</strong><br>• <strong>0% d'arnaque</strong> — nous contrôlons chaque annonce<br><br>Faites confiance à JappoImmo ! 🔒"
        },
        {
            keys: ['isi','institut','informatique','école','université','projet','soutenance','technologie','stack'],
            reply: "🚀 <strong>JappoImmo</strong> est une plateforme immobilière moderne conçue pour simplifier la recherche, la location et la vente de biens au Sénégal.<br><br>Stack technique :<br>• Backend : <strong>Laravel 12</strong><br>• Frontend : <strong>Bootstrap 5</strong><br>• Mobile : <strong>Flutter</strong><br>• Base de données : <strong>PostgreSQL</strong>"
        },
        {
            keys: ['merci','thank','parfait','super','excellent','bravo','bien compris'],
            reply: "😊 Avec plaisir ! N'hésitez pas à me poser d'autres questions. Je suis là pour vous aider à trouver votre bien idéal sur <strong>JappoImmo</strong> ! 🏠✨"
        },
        {
            keys: ['aide','aider','help','que fais','que peux','fonctionnalité'],
            reply: "🤖 Je peux vous aider sur ces sujets :<br>🏠 Recherche de biens<br>📅 Demandes de visites<br>👤 Création de compte<br>💰 Informations sur les prix<br>📍 Biens par ville<br>🔑 Location & Vente<br>📞 Contact & Support<br>📱 Application mobile<br><br>Tapez votre question ou cliquez sur une suggestion !"
        },
    ];

    const DEFAULT_REPLY = "🤔 Je n'ai pas bien compris votre question. Voici ce que je peux faire pour vous :<br><br>🏠 <a href='/biens' style='color:#1a6fc4;font-weight:600'>Voir les annonces</a><br>👤 <a href='/register' style='color:#1a6fc4;font-weight:600'>Créer un compte</a><br>📞 <a href='/contact' style='color:#1a6fc4;font-weight:600'>Nous contacter</a><br><br>Ou reformulez votre question, je ferai de mon mieux ! 😊";

    let chatOpen = false;

    function toggleChat() {
        chatOpen = !chatOpen;
        document.getElementById('chatbotWindow').classList.toggle('open', chatOpen);
        document.getElementById('chatIcon').className = chatOpen ? 'bi bi-x-lg' : 'bi bi-robot';
        const notif = document.getElementById('chatNotif');
        if (chatOpen && notif) notif.style.display = 'none';
    }

    function sendSugg(text) {
        document.getElementById('chatInput').value = text;
        document.getElementById('chatSugg').style.display = 'none';
        sendMsg();
    }

    function addMsg(role, html) {
        const box = document.getElementById('chatMessages');
        const div = document.createElement('div');
        div.className = `msg ${role}`;
        div.innerHTML = role === 'bot'
            ? `<div class="bot-avatar">IA</div><div class="bubble">${html}</div>`
            : `<div class="bubble">${html}</div>`;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    function showTyping() {
        const box = document.getElementById('chatMessages');
        const div = document.createElement('div');
        div.id = 'typing'; div.className = 'msg bot';
        div.innerHTML = '<div class="bot-avatar">IA</div><div class="bubble"><div class="typing"><span></span><span></span><span></span></div></div>';
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    function getReply(text) {
        const lower = text.toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, ''); // enlever accents
        for (const item of KB) {
            if (item.keys.some(k => lower.includes(k.normalize('NFD').replace(/[\u0300-\u036f]/g, '')))) {
                return item.reply;
            }
        }
        return DEFAULT_REPLY;
    }

    function sendMsg() {
        const input = document.getElementById('chatInput');
        const text  = input.value.trim();
        if (!text) return;

        addMsg('user', text);
        input.value = '';
        input.style.height = 'auto';
        showTyping();

        // Simuler un délai de réflexion (800ms - 1.5s)
        const delay = 800 + Math.random() * 700;
        setTimeout(() => {
            const typing = document.getElementById('typing');
            if (typing) typing.remove();
            addMsg('bot', getReply(text));
        }, delay);
    }
</script>
