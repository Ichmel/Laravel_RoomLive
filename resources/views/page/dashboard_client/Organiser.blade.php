
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Organisation de Réunion</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' href='style/dashboard.css'>
    <style>
        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 22px;
        }

        @media (max-width: 500px) {
            .form-container h2 {
            margin-bottom: 20px;
            font-size: 18px;
        }
        }
        .form-group {
            margin-bottom: 15px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-group button:hover {
            background-color: #0056b3;
        }

        .error-message {
            padding-top: 0px;
            color: red;
            text-align: center;
        }

        .password-toggle {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            right: 5px;
            cursor: pointer;
        }

        .gmt-label {
            margin-left: 5px;
            font-size: 14px;
            color: #555;
        }

        
        .stream_room {
        height: 80vh;
        display: flex;
        gap: 3rem;
        align-items: center;
        cursor: pointer;
        justify-content: center;
        }

        
        .toast {
        display: none;
        position: fixed;
        top: 100px;
        left: 100%;
        padding: 20px 30px;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        z-index: 1000;
        }

        .toast.success {
        background-color: #54d322;
    }

    </style>

</head>
<body>
    <div id="toast" class="toast"></div>
    <header id="nav">
        <div class="nav--lists">
            <button id="members__button">
                <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd">
                    <path d="M24 18v1h-24v-1h24zm0-6v1h-24v-1h24zm0-6v1h-24v-1h24z" fill="#ede0e0">
                        <path d="M24 19h-24v-1h24v1zm0-6h-24v-1h24v1zm0-6h-24v-1h24v1z" />
                </svg>
            </button>
            <a href="index.html">
                <h3 id="logo" class="logo">
                    <img src="image/logo.png" alt="Site Logo">
                    <span>RoomLive</span>
                </h3>
            </a>
        </div>  
       
        
        
        <div id="nav__links">
            <div class='date'>
                <?php echo gmdate('d/m/Y H:i'); ?> Heure GMT
            </div>
        
        </div>
        
        
        <a id="user__button">
            <span id="user-info"></span>
        </a>
        
        <div id="modal" class="modal">
            <div class="modal-header">
                <h2>RoomLive</h2>
                <button id="close-modal" class="close-button">&times;</button>
            </div>
            <div class="modal-content">
                <div class="content">
                    <p id="user-affiche"></p>
                    <p id="user"></p>
                    <div class="date">
                        <?php echo gmdate('d/m/Y H:i'); ?> Heure GMT
                    </div>
                </div>
                
                
            </div>
        </div>
        
        
       
    </header>
    <main class="container">
        <div id="room__container">
            <section id="members__container">
                <ul id="member__list">
                    <li class="member__wrapper" id="homeLink">
                        <a href="{{url('dashboard')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="currentColor">
                                <path d="M19 21H5C4.44772 21 4 20.5523 4 20V11L1 11L11.3273 1.6115C11.7087 1.26475 12.2913 1.26475 12.6727 1.6115L23 11L20 11V20C20 20.5523 19.5523 21 19 21ZM13 19H18V9.15745L12 3.7029L6 9.15745V19H11V13H13V19Z"></path>
                            </svg>
                            <span class="green__icon">Acceuil</span>
                        </a>
                    </li>
                    <li class="member__wrapper" id="homeLink">
                        <a href="{{url('list_jour')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="currentColor">
                                <path d="M14 10.25L17 8V14L14 11.75V14H7V8H14V10.25ZM5.76282 17H20V5H4V18.3851L5.76282 17ZM6.45455 19L2 22.5V4C2 3.44772 2.44772 3 3 3H21C21.5523 3 22 3.44772 22 4V18C22 18.5523 21.5523 19 21 19H6.45455Z"></path>
                            </svg>
                            <span class="green__icon">Réunion</span>
                        </a>
                    </li>
                    <li class="member__wrapper">
                        <span > 
                            <a id="deconnexion">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="currentColor">
                                    <path d="M4 18H6V20H18V4H6V6H4V3C4 2.44772 4.44772 2 5 2H19C19.5523 2 20 2.44772 20 3V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V18ZM13 16L14.4 14.6L11.8 12H20V10H11.8L14.4 7.4L13 6L8 11L13 16Z"></path>
                                </svg>
                                <span class="red__icon">Deconnexion</span>
                            </a>
                        </span>
                    </li>
                </ul>
            </section>
            <section id="stream__container">
                <div class='stream_room'> 
                  
                  

                    <div class="form-container">
                        <h2>Formulaire Organisation d'une Réunion</h2>
                        <form method="post"  id="createReunionButtonForm">
                            <input type="hidden" id="email" name="email">
                          
                            <div class="form-group">
                                <label>Nom de la Réunion :</label>
                                <input type="text" name="nom" required>
                                <p class="error-message" id="errornom"></p>
                            </div>
                
                            <div class="form-group">
                                <label>Date :</label>
                                <input type="date" name="date" required>
                                <p class="error-message" id="errordate"></p>
                            </div>
                
                            <div class="form-group">
                                <label>Heure ouverture :</label>
                                <div style="display: flex; align-items: center;">
                                    <input type="time" name="heureouv" required>
                                    <span class="gmt-label">GMT</span>
                                </div>
                                <p class="error-message" id="errorheure"></p>
                            </div>
                
                
                            <div class="form-group">
                                <button type="button" id="createReunionButton" >Créer</button>
                            </div>
                            <p class="error-message" id="nom-error"></p>
                        </form>
                    </div>
                 
                 


                </div>
            </section>
    </main>


    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function () {
            const memberContainer = document.getElementById('members__container');
            const memberButton = document.getElementById('members__button');
    
            
    
            let activeMemberContainer = false;
            
    
            memberButton.addEventListener('click', () => {
                if (activeMemberContainer) {
                    memberContainer.style.display = 'none';
                } else {
                    memberContainer.style.display = 'block';
                }
                activeMemberContainer = !activeMemberContainer;
            });
    
           
            const chatButton = document.getElementById('chat__button');
            const navLinks = document.getElementById('nav__links');
    
            
       
    
        
        });
    
    
    </script>
    
    
    <script>
           document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal');
        const closeModal = document.getElementById('close-modal');
        const openModal = document.getElementById('user__button');
    
        // Fonction pour ouvrir le modal
        function openModalFunc() {
            const mediaQuery = window.matchMedia('(max-width: 768px)');
            if (mediaQuery.matches) { // Vérifie si la condition media est remplie
                modal.style.display = 'flex';
            }
        }
    
        // Fonction pour fermer le modal
        function closeModalFunc() {
            modal.style.display = 'none';
        }
    
        // Ajouter les événements
        openModal.addEventListener('click', openModalFunc);
        closeModal.addEventListener('click', closeModalFunc);
    
        // Fermer le modal si l'utilisateur clique en dehors du contenu
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModalFunc();
            }
        });
        });
    
           
    </script>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js";
        import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-auth.js";
        import { getDatabase, ref, set, get, child } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-database.js";
    
        const firebaseConfig = {
            apiKey: "{{ config('services.firebase.apikey') }}",
            authDomain: "{{ config('services.firebase.authDomain') }}",
            projectId: "{{ config('services.firebase.projectId') }}",
            storageBucket: "{{ config('services.firebase.storageBucket') }}",
            messagingSenderId: "{{ config('services.firebase.messagingSenderId') }}",
            appId: "{{ config('services.firebase.appId') }}",
            measurementId: "{{ config('services.firebase.measurementId') }}",
            databaseURL: "{{ config('services.firebase.databaseURL') }}"
        };
    
        const app = initializeApp(firebaseConfig);
        const auth = getAuth();
        const database = getDatabase();
    
        function useAuth() {
            let currentUser = null;
    
            onAuthStateChanged(auth, (user) => {
                if (user) {
            currentUser = user;
            // Récupérer la première lettre de l'email et la mettre en majuscule
            document.getElementById('user').innerText = `${user.email}`;
            const firstLetter = user.email.charAt(0).toUpperCase();
            const userInfoElement = document.getElementById('user-info');

            const userElement = document.getElementById('user-affiche');
            
            
            // Définir la couleur de fond en fonction de la lettre
            let backgroundColor;
            if (firstLetter >= 'A' && firstLetter <= 'F') {
                backgroundColor = 'black';
            } else if (firstLetter >= 'G' && firstLetter <= 'M') {
                backgroundColor = 'blue';
            } else if (firstLetter >= 'N' && firstLetter <= 'S') {
                backgroundColor = 'brown'; 
            } else if (firstLetter >= 'T' && firstLetter <= 'Z') {
                backgroundColor = 'grey';
            }

            // Appliquer le style de fond à la première lettre
            
            userElement.innerText = firstLetter;
            userElement.style.backgroundColor = backgroundColor;
            userElement.style.color = 'white'; // Pour s'assurer que le texte est lisible
            userElement.style.width = '40px';
            userElement.style.height = '40px';
            userElement.style.borderRadius = '50%'; // Pour faire un cercle complet
            userElement.style.display = 'flex'; // Pour utiliser flexbox
            userElement.style.alignItems = 'center'; // Centre le texte verticalement
            userElement.style.justifyContent = 'center'; 
            userElement.style.border = '2px solid white'; 


            userInfoElement.innerText = firstLetter;
            userInfoElement.style.backgroundColor = backgroundColor;
            userInfoElement.style.color = 'white'; // Pour s'assurer que le texte est lisible
            userInfoElement.style.width = '30px';
            userInfoElement.style.height = '30px';
            userInfoElement.style.borderRadius = '50%'; // Pour faire un cercle complet
            userInfoElement.style.display = 'flex'; // Pour utiliser flexbox
            userInfoElement.style.alignItems = 'center'; // Centre le texte verticalement
            userInfoElement.style.justifyContent = 'center'; // Centre le texte horizontalement
            console.log('Utilisateur connecté:', user);
       
                } else {
                    currentUser = null;
                    document.getElementById('user-info').innerText = 'Aucun utilisateur connecté';
                    console.log('Aucun utilisateur connecté');
                }
            });
    
            return currentUser;
        }
    
        function showToast(message, type) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.className = `toast ${type}`;
      toast.style.display = 'block';
      setTimeout(() => {
        toast.style.display = 'none';
      }, 7000);
        }
            
            // fonction de vérification si le nom de réunion existe déjà
        async function checkIfReunionExists(nom) {
            const dbRef = ref(database, 'reunions');
            const snapshot = await get(dbRef);

            if (snapshot.exists()) {
                const reunions = snapshot.val();
                for (const key in reunions) {
                    if (reunions[key].nom === nom) {
                        return true; // Le nom existe déjà
                    }
                }
            }
            return false; // Le nom n'existe pas encore
        }

        async function submitForm() {
            const form = document.getElementById('createReunionButtonForm');
            const nom = form.nom.value;
            const date = form.date.value;
            const heureouv = form.heureouv.value;

            // Clear previous error messages
            setError('errornom', '');
            setError('errordate', '');
            setError('errorheure', '');

            // Validation
            let valid = true;
            if (nom.trim() === '') {
                setError('errornom', 'Le nom est requis.');
                valid = false;
            }
            if (date.trim() === '') {
                setError('errordate', 'La date est requise.');
                valid = false;
            }
            if (heureouv.trim() === '') {
                setError('errorheure', 'L\'heure d\'ouverture est requise.');
                valid = false;
            }

            if (!valid) return;

            try {
               

                const currentUser = useAuth();
                const reunionId = generateUniqueId();
                const email = sessionStorage.getItem('email');

                await set(ref(database, 'reunions/' + reunionId), {
                    nomreunion: nom,
                    date: date,
                    heureouv: heureouv,
                    codereunion: generateCodeSalle(),
                    email: email,
                });

                showToast('Création de la Réunon réussit ', 'success');
                form.reset(); // Reset form after submission
                window.location.href = '/list_jour'; // Redirection vers le Dashboard
            } catch (error) {
                console.error('Erreur lors de la création de la réunion:', error);
                document.getElementById('nom-error').textContent = 'Erreur lors de la création de la réunion.';
            }
        }

        function setError(elementId, message) {
            document.getElementById(elementId).textContent = message;
        }

        function generateUniqueId() {
            return 'reunion-' + Math.random().toString(36).substr(2, 9);
        }

        function generateCodeSalle() {
            let letters = '';
            let numbers = '';

            for (let i = 0; i < 4; i++) {
                letters += String.fromCharCode(65 + Math.floor(Math.random() * 26)); // Génère une lettre majuscule aléatoire (de A à Z)
                numbers += Math.floor(Math.random() * 10); // Génère un chiffre aléatoire (de 0 à 9)
            }

            const code = (letters + numbers).split('').sort(() => Math.random() - 0.5).join(''); // Mélange les lettres et les chiffres
            return code;
        }

        // Exécution de la fonction après le chargement de la page
        document.addEventListener('DOMContentLoaded', function () {
            
            useAuth();
            
            const email = sessionStorage.getItem('email');
            if (!email) {
                window.location.href = '../login';
            } else {
                document.getElementById('email').value = email;
            }

            // Récupération de la date et de l'heure actuelles en GMT
            const currentDate = new Date().toISOString().split('T')[0];
            const currentTime = new Date().toISOString().split('T')[1].substring(0, 5);

            // Remplissage des champs de date et d'heure avec les valeurs actuelles en GMT
            document.getElementsByName('date')[0].setAttribute('value', currentDate);
            document.getElementsByName('heureouv')[0].setAttribute('value', currentTime);
            
           

            const createReunionButton = document.getElementById('createReunionButton');
            createReunionButton.addEventListener('click', submitForm);
        });

        const deconnexionButton = document.getElementById('deconnexion');
            deconnexionButton.addEventListener('click', function() {
                sessionStorage.removeItem('email');
                sessionStorage.removeItem('nomreunion');
                sessionStorage.removeItem('display_name');
                sessionStorage.removeItem('Heure_debut');
                 sessionStorage.removeItem('codereunion');
                  sessionStorage.removeItem('uid');
                  window.location.href = '/home';
        });

    </script>
    
</body>
</html>

