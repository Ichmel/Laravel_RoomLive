<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Tableau de Bord</title>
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
        <div id="room__container">
            <section id="members__container">
                <ul id="member__list">
                    <li class="member__wrapper">
                        <a href="{{ url('dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : 'inactive' }}">
                            <svg class="button_icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor">
                                <path d="M19 21H5C4.44772 21 4 20.5523 4 20V11L1 11L11.3273 1.6115C11.7087 1.26475 12.2913 1.26475 12.6727 1.6115L23 11L20 11V20C20 20.5523 19.5523 21 19 21ZM13 19H18V9.15745L12 3.7029L6 9.15745V19H11V13H13V19Z"></path>
                            </svg>
                            <span class="green__icon">Accueil</span>
                        </a>
                    </li>
                    <li class="member__wrapper">
                        <a href="{{ url('list_jour') }}" class="{{ Request::is('list_jour') ? 'active' : 'inactive' }}">
                            <svg class="button_icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor">
                                <path d="M14 10.25L17 8V14L14 11.75V14H7V8H14V10.25ZM5.76282 17H20V5H4V18.3851L5.76282 17ZM6.45455 19L2 22.5V4C2 3.44772 2.44772 3 3 3H21C21.5523 3 22 3.44772 22 4V18C22 18.5523 21.5523 19 21 19H6.45455Z"></path>
                            </svg>
                            <span class="green__icon">Réunion</span>
                        </a>
                    </li>
                    <li class="member__wrapper">
                        <span > 
                            <a id="deconnexion" >
                                <svg class="button_icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M4 18H6V20H18V4H6V6H4V3C4 2.44772 4.44772 2 5 2H19C19.5523 2 20 2.44772 20 3V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V18ZM13 16L14.4 14.6L11.8 12H20V10H11.8L14.4 7.4L13 6L8 11L13 16Z"></path>
                                </svg>
                                <span class="red__icon">Déconnexion</span>
                            </a>
                        </span>
                    </li>
                </ul>
            </section>

            <section id="stream__container">
                <div class="stream__body">
                     
                    <div class="container">
                        <div class="row">
                            <!-- Colonne pour organiser une réunion -->
                            <div class="col demarrage-container1">
                                <div class="encour">
                                    <span>Organiser une Réunion</span>
                                </div>
                                <p>Créez une réunion, invitez des participants et interagissez grâce au partage d’écran, à l’audioconférence et à la vidéoconférence.</p>
                    
                                <div class="salle_btn">
                                    <a href="{{url('rejoindre') }}" class="btn">Rejoindre  </a>
                                    <a  href="{{url('organiser') }}" class="bt">Organiser </a>
                                </div>
                            </div>
                    
                            <!-- Colonne pour le démarrage d'une réunion -->
                            <div class="col demarrage-container">
                               <div class="encour">
                                    <span>Réunion en cour</span>
                               </div>
                                <div class="demarrage">
                                    <div id='supprimer' class='supprimer'>
                                        <div class="red-dot">
                                            <svg class="close-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="rgba(253,0,0,1)">
                                                <path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                        
                                    <div class="dem ">
                                    
                                        <div class="icons">
                                            <svg class="point-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(255,6,6,1)"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"></path></svg>
                                            <svg class="video-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M14 10.25L17 8V14L14 11.75V14H7V8H14V10.25ZM5.76282 17H20V5H4V18.3851L5.76282 17ZM6.45455 19L2 22.5V4C2 3.44772 2.44772 3 3 3H21C21.5523 3 22 3.44772 22 4V18C22 18.5523 21.5523 19 21 19H6.45455Z"></path></svg>
                                        </div>
                        
                                        <p id="dure_demarrage"></p>
                                    </div>
                        
                                    <div class="reu">
                                        <div>
            
                                            
                                            <div class="demeur">
                                                <span>Code Réunion : </span>
                                                <span class="code" id="codeReunionDisplay"></span>
                                            </div>
                                            
                                        </div>
                                    
                                        <div class="salle_btn">   
                                            <a href="{{ url('rejoindre') }}" class="btn">Retour</a>                     
                                        </div>
                                    </div>
                                    
                            </div>
                        </div>   
                    </div>
                    
                </div>
            </section>
        </div>
    </main>

    
</body>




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

    // Récupération de la date et de l'heure actuelles
    const currentDate = new Date().toISOString().split('T')[0].replace(/-/g, '/');
    const currentTime = new Date().toISOString().split('T')[1].slice(0, 5);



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
    import { getAuth, onAuthStateChanged   } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-auth.js";
    import { getDatabase, ref, get , update} from "https://www.gstatic.com/firebasejs/10.12.5/firebase-database.js";
    // Configuration Firebase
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

    // Initialisation Firebase
    const app = initializeApp(firebaseConfig);
    const auth = getAuth();
    const database = getDatabase();

    // Fonction pour surveiller l'état d'authentification
   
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




    // Exécution de la fonction après le chargement de la page
    document.addEventListener('DOMContentLoaded', function () {
        useAuth();

        
        const codeReunion = sessionStorage.getItem('codereunion');

        // Injecter les valeurs dans les éléments correspondants
        document.getElementById('codeReunionDisplay').textContent = codeReunion ? codeReunion : 'Non spécifié';

        const email = sessionStorage.getItem('email');
        if (!email) {
            window.location.href = '/login';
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


  
        const Heure_d = sessionStorage.getItem('Heure_debut');
        const demarrageContainer = document.querySelector('.demarrage-container');

    if (Heure_d) {
         const Heure_d_parts = Heure_d.split(':');
         const Heure_d_date = new Date(Date.UTC(1970, 0, 1, Heure_d_parts[0], Heure_d_parts[1], Heure_d_parts[2]));

         function updateDureDemarrage() {
        const currentTime = new Date();
        const duree = currentTime - Heure_d_date;
        const dureeDate = new Date(duree);
        const hours = String(dureeDate.getUTCHours()).padStart(2, '0');
        const minutes = String(dureeDate.getUTCMinutes()).padStart(2, '0');
        const seconds = String(dureeDate.getUTCSeconds()).padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;
        document.getElementById('dure_demarrage').textContent = timeString;
        return timeString; // Return the duration as a string
    }

    const intervalId = setInterval(updateDureDemarrage, 1000);
    updateDureDemarrage();

    const supprimerButton = document.getElementById('supprimer');
    supprimerButton.addEventListener('click', function() {
        const dureeReunion = updateDureDemarrage(); // Get the current duration
        sessionStorage.setItem('dure_reunion', dureeReunion); // Store it in sessionStorage
        sessionStorage.removeItem('Heure_debut');
        clearInterval(intervalId); // Stop the interval to prevent further updates
        window.location.reload();
    });
    } else {
        demarrageContainer.style.display = 'none';
    }


    const dure = sessionStorage.getItem('dure_reunion');
    const codeReunion = sessionStorage.getItem('codereunion');

    if (codeReunion) {
    const reunionsRef = ref(database, 'reunions');

    get(reunionsRef).then((snapshot) => {
        if (snapshot.exists()) {
            const reunions = snapshot.val();
            let matchingReunionKey = null;

            // Rechercher la réunion avec le code correspondant
            for (const key in reunions) {
                if (reunions[key].codereunion === codeReunion) {
                    matchingReunionKey = key;
                    break;
                }
            }

            if (matchingReunionKey) {
                const matchingReunionRef = ref(database, `reunions/${matchingReunionKey}`);
                update(matchingReunionRef, {
                    dure_reunion: dure
                })
                .then(() => {
                    console.log('Heure_debut mise à jour avec succès.');
                    sessionStorage.removeItem('dure_reunion');
                })
                .catch((error) => {
                    console.error('Erreur lors de la mise à jour de Heure_debut:', error);
                });
            } else {
                console.log('Le code de réunion ne correspond pas.');
            }
        } else {
            console.log('Aucune donnée trouvée pour ce code de réunion.');
        }
    }).catch((error) => {
        console.error('Erreur lors de la récupération des données:', error);
    });
    } else {
        console.log('Heure_debut ou codereunion non trouvés dans sessionStorage.');
    }


      
</script>
  

</html>
