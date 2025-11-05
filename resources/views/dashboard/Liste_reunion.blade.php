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
            <a href="{{url('home') }}">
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

    <main class="admin ">
        <div class="navel1">
            <div class="nav-list">
                <span class="userContainer2">
                    <span id="reunionCount">0</span> réunions
                </span>
            </div>
        
            <div class="nav-list">
                <span class="userContainer3">
                    <span id="reunionAbouti">0</span> Organisées
                </span>
            </div>
        </div>
        

        <div class="table-responsive">
            <table class="table bordered custom-table">
                <thead>
                    <tr>
                        <th colspan="5" class="bg-dark text-white">
                            <h4 style="margin: 0; padding: 10px; display: flex; align-items: center;">
                                Listes des Reunions de <p id="emailreunion" style="margin-left: 5px;"></p>
                            </h4>
                        </th>
                    </tr>
                    <tr>
                        <th style="width: 30%;">Nom_de_Reunion</th>
                        <th style="width: 30%;">Code_de_Reunion</th>
                        <th style="width: 30%;">Date_de_Creation</th>
                        <th style="width: 10%;">Action</th>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <!-- Les données seront insérées ici -->
                </tbody>
            </table>
        </div>

        <nav aria-label="Pagination">
            <ul class="pagination">
                <li class="page-item disabled" id="previousPage">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item" id="nextPage">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
        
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
        const db = getDatabase(app);
        const reunionsRef = ref(db, 'reunions');

    
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' });
        }
    
        const emailreunion = sessionStorage.getItem('emailreunion');
        document.getElementById('emailreunion').innerText = emailreunion;
 
        function updateReunionCount() {
            get(reunionsRef).then((snapshot) => {
                if (snapshot.exists()) {
                    const reunions = snapshot.val();
                    let reunionCount = 0;

                    // Compter les réunions où l'email correspond
                    for (let id in reunions) {
                        const data = reunions[id];
                        if (data.email === emailreunion) {
                            reunionCount++;
                        }
                    }

                    document.getElementById('reunionCount').innerText = reunionCount;
                } else {
                    document.getElementById('reunionCount').innerText = 0;
                }
            }).catch((error) => {
                console.error("Erreur lors de la récupération des données:", error);
                document.getElementById('reunionCount').innerText = 0;
            });
        }

        function updateReunionAboutiCount() {
            get(reunionsRef).then((snapshot) => {
                if (snapshot.exists()) {
                    const reunions = snapshot.val();
                    let reunionAbouti = 0;

                    // Compter les réunions où l'email correspond et dure_reunion est défini
                    for (let id in reunions) {
                        const data = reunions[id];
                        if (data.email === emailreunion && data.dure_reunion) {
                            reunionAbouti++;
                        }
                    }

                    document.getElementById('reunionAbouti').innerText = reunionAbouti;
                } else {
                    document.getElementById('reunionAbouti').innerText = 0;
                }
            }).catch((error) => {
                console.error("Erreur lors de la récupération des données:", error);
                document.getElementById('reunionAbouti').innerText = 0;
            });
        }





        function useAuth() {
            onAuthStateChanged(auth, (user) => {
                if (user) {
                    document.getElementById('user').innerText = `${user.email}`;
                    const firstLetter = user.email.charAt(0).toUpperCase();
                    setUserInfoStyle(firstLetter);
    
                    const emailreunion = sessionStorage.getItem('emailreunion');
                    if (emailreunion) {
                        fetchReunionsByEmail(emailreunion);
                    } else {
                        console.log("Aucun email trouvé dans sessionStorage");
                    }
                } else {
                    console.log("L'utilisateur n'est pas connecté");
                }
            });
        }
    
        function setUserInfoStyle(firstLetter) {
            const userElement = document.getElementById('user-affiche');
            const userInfoElement = document.getElementById('user-info');
            const backgroundColor = getBackgroundColor(firstLetter);
    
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
        }
    
        function getBackgroundColor(firstLetter) {
            if (firstLetter >= 'A' && firstLetter <= 'F') {
                return 'black';
            } else if (firstLetter >= 'G' && firstLetter <= 'M') {
                return 'blue';
            } else if (firstLetter >= 'N' && firstLetter <= 'S') {
                return 'brown';
            } else if (firstLetter >= 'T' && firstLetter <= 'Z') {
                return 'grey';
            }
        }
    
        let currentPage = 1;
        const rowsPerPage = 10;
        let totalPages = 1;
        let filteredReunions = [];
    
        function updatePaginationButtons() {
            const previousPageButton = document.getElementById('previousPage');
            const nextPageButton = document.getElementById('nextPage');
    
            previousPageButton.classList.toggle('disabled', currentPage === 1);
            nextPageButton.classList.toggle('disabled', currentPage === totalPages);
        }
    
        function renderPage(page) {
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const usersBody = document.getElementById('usersBody');
    
            usersBody.innerHTML = ''; // Clear previous rows
    
            const pageData = filteredReunions.slice(start, end);
    
            for (const data of pageData) {
                const dateCreatFormatted = data.date ? formatDate(data.date) : 'N/A';
                const CodeReunion = data.codereunion;
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${data.nomreunion}</td>
                    <td>${CodeReunion}</td>
                    <td>${dateCreatFormatted}</td>
                    <td>
                        <a href="{{url('reunion')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" fill="currentColor">
                                <path d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381 14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026 10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z"></path>
                            </svg>
                        </a>
                    </td>
                `;
                usersBody.appendChild(row);
    
                const link = row.querySelector('a');
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    saveCodeReunion(CodeReunion);
                    window.location.href = "{{url('reunion')}}";
                });
            }
            
            updatePaginationButtons();
        }
    
        function fetchReunionsByEmail(emailreunion) {
            const usersRef = ref(db, 'reunions');
            get(usersRef).then((snapshot) => {
                if (snapshot.exists()) {
                    filteredReunions = Object.values(snapshot.val()).filter(data => data.email === emailreunion);
                    
                    // Trier les réunions par date, du plus récent au plus ancien
                    filteredReunions.sort((a, b) => new Date(b.date) - new Date(a.date));
                    
                    totalPages = Math.ceil(filteredReunions.length / rowsPerPage);
                    currentPage = 1; // Réinitialiser à la première page
                    renderPage(currentPage);
                } else {
                    console.log("Aucune donnée disponible");
                }
            }).catch((error) => {
                console.error("Erreur lors de la récupération des réunions:", error);
            });
        }

    
        document.getElementById('previousPage').addEventListener('click', (e) => {
            e.preventDefault();
            if (currentPage > 1) {
                currentPage--;
                renderPage(currentPage);
            }
        });
    
        document.getElementById('nextPage').addEventListener('click', (e) => {
            e.preventDefault();
            if (currentPage < totalPages) {
                currentPage++;
                renderPage(currentPage);
            }
        });
    
        const deconnexionButton = document.getElementById('deconnexion');
        deconnexionButton.addEventListener('click', function() {
            sessionStorage.removeItem('email');
            sessionStorage.removeItem('emailreunion');
            sessionStorage.removeItem('code_reunion');
            window.location.href = '/home';
        });
    
        function saveCodeReunion(CodeReunion) {
            sessionStorage.setItem('code_reunion', CodeReunion);
        }
    
        useAuth();
        updateReunionCount();
        updateReunionAboutiCount();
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
