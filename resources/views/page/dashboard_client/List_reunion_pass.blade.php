<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Organisation de Réunion</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' href='style/dashboard.css'>


</head>
<body>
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
        <div class="row">
            <section id="members__container" class="col-3">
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
                            <a id="deconnexion">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="currentColor">
                                    <path d="M4 18H6V20H18V4H6V6H4V3C4 2.44772 4.44772 2 5 2H19C19.5523 2 20 2.44772 20 3V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V18ZM13 16L14.4 14.6L11.8 12H20V10H11.8L14.4 7.4L13 6L8 11L13 16Z"></path>
                                </svg>
                                <span class="red__icon">Déconnexion</span>
                            </a>
                    </li>
                </ul>
            </section>
            <section id="stream__container" class="col-9">
                <div class='stream'> 
                    <ul class="navel">
                        <li class="nav-item">
                            <a href="{{ url('list_jour') }}" class="{{ Request::is('list_jour') ? 'active' : 'inactive' }}">
                                <span>Réunion du jour</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('list_prochain') }}" class="{{ Request::is('list_prochain') ? 'active' : 'inactive' }}">
                                <span>Réunion à organiser</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('list_pass') }}" class="{{ Request::is('list_pass') ? 'active' : 'inactive' }}">
                                <span>Réunion déjà organisée</span>
                            </a>
                        </li>

                        <a href="{{url('rejoindre') }}" class="btnnav">Rejoindre  </a>

                    </ul>
                  
                    <div class="table-responsive">
                        <table class="table bordered custom-table">
                            <thead>
                                <tr>
                                    <th colspan="4" class="bg-dark text-white">
                                        <h4 style="margin: 0; padding: 10px;">Liste de Réunion passé</h4>
                                    </th>
                                </tr>
                                <tr>
                                    <th style="width: 30%;">Nom du Réunion</th>
                                    <th style="width: 20%;">Code Réunion</th>
                                    <th style="width: 30%;">Date</th>
                                    <th style="width: 20%;">Heure Ouv</th>
                                </tr>
                            </thead>
                            <tbody id="reunionBody">
                                <!-- Les données seront insérées ici -->
                            </tbody>
                        </table>
                    </div>
                    

                    

                </div>
            </section>
    </main>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js";
        import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-auth.js";
        import { getDatabase, ref, get } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-database.js";
    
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
    
        // Get current date in 'Y/m/d' format
        const currentDate = new Date().toISOString().slice(0, 10).replace(/-/g, '/');
    
        function useAuth() {
            let currentUser = null;
            // Display user info and fetch meetings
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
       
                    // Reference to the 'reunions' node in the database
                    const reunionsRef = ref(database, 'reunions');
    
                    // Fetch meetings
                    get(reunionsRef).then((snapshot) => {
                    if (snapshot.exists()) {
                        const reunionBody = document.getElementById('reunionBody');
                        const reunions = snapshot.val();
                        reunionBody.innerHTML = ''; // Clear previous results

                        // Créez un tableau pour stocker les réunions de l'utilisateur dont la date est passée
                        const filteredReunions = [];

                        for (let id in reunions) {
                            const data = reunions[id];
                            const meetingDate = data.date.replace(/-/g, '/');
                            if (data.email === user.email && meetingDate < currentDate) {
                                filteredReunions.push(data);
                            }
                        }

                        // Trier les réunions par date (les plus récentes en premier)
                        filteredReunions.sort((a, b) => new Date(b.date + ' ' + b.heureouv) - new Date(a.date + ' ' + a.heureouv));

                        // Afficher seulement les deux réunions les plus récentes
                        const recentReunions = filteredReunions.slice(0, 5);
                        recentReunions.forEach((data) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${data.nomreunion}</td>
                                <td>${data.codereunion}</td>
                                <td>${data.date}</td>
                                <td>${data.heureouv}</td>
                            `;
                            reunionBody.appendChild(row);
                        });
                    } else {
                        console.log("No data available");
                    }
                }).catch((error) => {
                    console.error("Erreur lors de la récupération des données: ", error);
                });
                } else {
                    currentUser = null;
                    document.getElementById('user-info').innerText = 'Aucun utilisateur connecté';
                    console.log('Aucun utilisateur connecté');
                }
            });
    
            return currentUser;
        }
    
        // Exécution de la fonction après le chargement de la page
        document.addEventListener('DOMContentLoaded', function () {
            useAuth();
            const email = sessionStorage.getItem('email');
            if (!email) {
                window.location.href = 'login';
            } else {
                document.getElementById('email').value = email;
            }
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
    
</body>
</html>

