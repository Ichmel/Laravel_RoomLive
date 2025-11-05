<!DOCTYPE html>
<html>

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Tableau de Bord</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' href='style/dashboard.css'>
    <link rel='stylesheet' type='text/css' href='style/admin.css'>
    <style>
        /* CSS pour maintenir l'en-tête de la table en place */
        .table-responsive {
            max-height: 400px; /* Ajustez la hauteur selon vos besoins */
            overflow-y: auto;
            border: 1px solid #ccc;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table th, .custom-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .custom-table thead th {
            background-color: #333;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 10;
        }
    </style>
</head>

<body>
    <header id="nav">
        <div class="nav--lists">
            <a href="{{url('home') }}" >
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

                    <ul class="navele nav-link">
                      
                        <li class="nav-item">
                            <a href="{{ url('accueil') }}" class="{{ Request::is('accueil') ? 'active' : 'inactive' }}">
                                <span>Accueil </span>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a id="deconnexion">Déconnexion</a>
                        </li>
        
                    </ul>
                </div>
            </div>
        </div>
    </header>


    <section class="admin mt-5">
        <div class="table-responsive">
            <table class="table bordered custom-table">
                <thead>
                    <tr>
                        <th colspan="5" class="bg-dark text-white d-flex">
                            <h4 style="margin: 0; padding: 10px;">Réunion de </h4>
                            <span id="emailreunion"></span>
                        </th>
                    </tr>
                    <tr>
                       
                        <th style="width: 30%;">Nom_Reunion</th>
                         <th style="width: 10%;">code_Reunion</th>
                        <th style="width: 20%;">Date_de_Creation</th>
                         <th style="width: 10%;">Heure_Reunion</th>
                        <th style="width: 10%;">Heure_de_Demarrage</th>
                         <th style="width: 10%;">Dure_Reunion</th>
                       
                    </tr>
                </thead>
                <tbody id="reunionBody">
                    <!-- Les données seront insérées ici -->
                </tbody>
            </table>
        </div>
    </section>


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
        const db = getDatabase(app);
    
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' })
        }
    
        function useAuth() {
            onAuthStateChanged(auth, (user) => {
                const CodeReunion = sessionStorage.getItem('code_reunion');

              

                 const emailreunion = sessionStorage.getItem('emailreunion');

                    document.getElementById('emailreunion').innerText = emailreunion;


    
                if (user) {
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
    
                    // Appliquer les styles à l'élément utilisateur
                    const styles = {
                        backgroundColor: backgroundColor,
                        color: 'white',
                        width: '40px',
                        height: '40px',
                        borderRadius: '50%',
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'center',
                        border: '2px solid white'
                    };
    
                    Object.assign(userElement.style, styles);
                    userElement.innerText = firstLetter;
    
                    const miniStyles = { width: '30px', height: '30px' };
                    Object.assign(userInfoElement.style, { ...styles, ...miniStyles });
                    userInfoElement.innerText = firstLetter;
    
                    console.log('Utilisateur connecté:', user);
    
                    if (CodeReunion) {
                        get(ref(db, 'reunions')).then((snapshot) => {
                            if (snapshot.exists()) {
                                const reunionBody = document.getElementById('reunionBody');
                                const reunions = snapshot.val();
                                reunionBody.innerHTML = ''; // Effacer les résultats précédents
    
                                for (let id in reunions) {
                                    const data = reunions[id];
                                    if (data.codereunion === CodeReunion) {
                                        const dateCreatFormatted = data.date ? formatDate(data.date) : 'N/A';
                                        
                                        const row = document.createElement('tr');
                                        row.innerHTML = `
                                            <td>${data.nomreunion}</td>
                                            <td>${data.codereunion}</td>
                                            <td>${dateCreatFormatted}</td>
                                            <td>${data.heureouv}</td>
                                            <td>${data.heure_debut}</td>
                                            <td>${data.dure_reunion}</td>
                                        `;
                                        reunionBody.appendChild(row);
                                    }
                                }
                            } else {
                                console.log("Aucune donnée disponible");
                            }
                        }).catch((error) => {
                            console.error("Erreur lors de la récupération des réunions:", error);
                        });
                    } else {
                        console.log("Aucun code réunion trouvé dans sessionStorage");
                    }
                } else {
                    console.log("L'utilisateur n'est pas connecté");
                }
            });
        }

        const deconnexionButton = document.getElementById('deconnexion');
        deconnexionButton.addEventListener('click', function() {
            sessionStorage.removeItem('email');
            sessionStorage.removeItem('emailreunion');
            sessionStorage.removeItem('code_reunion');
            window.location.href = '/home';
         });
    
        useAuth();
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
        const mediaQuery = window.matchMedia('(max-width: 2000px)');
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
