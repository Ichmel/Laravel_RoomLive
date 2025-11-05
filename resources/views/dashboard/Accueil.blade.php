<!DOCTYPE html>
<html>

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Tableau de Bord Administrateur</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' href='style/dashboard.css'>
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
            <a href="{{url('home')}}">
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

    <main class="admin">
       
            <div class="navel1 ">
                <div class="nav-list">
                        <span class="userContainer">
                            <span id="userCount">0</span> utilisateurs
                        </span>
                    </div>

                    <div class="nav-list">
                        <span class="userContainer2">
                            <span id="reunionCount">0</span> reunions
                        </span>
                    </div>

                    <div class="nav-list">
                        <span class="userContainer3">
                            <span id="reunionAbouti">0</span> Organiséés
                        </span>
                    </div>
                    
                
                
              
                </div>
        
        

        <div class="table-responsive">
            <table class="table bordered custom-table">
                <thead>
                    <tr>
                        <th colspan="5" class="bg-dark text-white">
                            <h4 style="margin: 0; padding: 10px;">Listes des Utilisateurs</h4>
                        </th>
                    </tr>
                    <tr>
                        <th style="width: 30%;">Email</th>
                        <th style="width: 20%;">Nom</th>
                        <th style="width: 30%;">Date de Création</th>
                        <th style="width: 20%;">Action</th>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <!-- Les données seront insérées ici -->
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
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

</body>



    <script>
        // Récupération de la date et de l'heure actuelles
        const currentDate = new Date().toISOString().split('T')[0].replace(/-/g, '/');
        const currentTime = new Date().toISOString().split('T')[1].slice(0, 5);

        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('modal');
            const closeModal = document.getElementById('close-modal');
            const openModal = document.getElementById('user__button');

            function openModalFunc() {
                const mediaQuery = window.matchMedia('(max-width: 2000px)');
                if (mediaQuery.matches) {
                    modal.style.display = 'flex';
                }
            }

            function closeModalFunc() {
                modal.style.display = 'none';
            }

            openModal.addEventListener('click', openModalFunc);
            closeModal.addEventListener('click', closeModalFunc);

            window.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModalFunc();
                }
            });
        });

       
    </script>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-auth.js";
    import { getDatabase, ref, get } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-database.js";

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

    // Initialisation de Firebase
    const app = initializeApp(firebaseConfig);
    const auth = getAuth();
    const db = getDatabase(app);
    const usersRef = ref(db, 'users');
    const reunionsRef = ref(db, 'reunions');

    // Fonction pour formater les dates
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' }) 
           
    }

    // Fonction pour mettre à jour le nombre de réunions
    function updateReunionCount() {
        get(reunionsRef).then((snapshot) => {
            if (snapshot.exists()) {
                const reunionCount = Object.keys(snapshot.val()).length;
                document.getElementById('reunionCount').innerText = reunionCount;
            } else {
                document.getElementById('reunionCount').innerText = 0;
            }
        }).catch((error) => {
            console.error("Erreur lors de la récupération des données:", error);
            document.getElementById('reunionCount').innerText = 0;
        });
    }

            // Fonction pour mettre à jour le nombre de réunions
        function updateReunionAboutiCount() {
            get(reunionsRef).then((snapshot) => {
                if (snapshot.exists()) {
                    const reunions = snapshot.val();
                    let reunionCount = 0;

                    // Compter les réunions où `dure_reunion` est défini
                    for (let id in reunions) {
                        const data = reunions[id];
                        if (data.dure_reunion) { // Vérifier si `dure_reunion` est défini
                            reunionCount++;
                        }
                    }

                    document.getElementById('reunionAbouti').innerText = reunionCount;
                } else {
                    document.getElementById('reunionAbouti').innerText = 0;
                }
            }).catch((error) => {
                console.error("Erreur lors de la récupération des données:", error);
                document.getElementById('reunionAbouti').innerText = 0;
            });
        }


    // Fonction d'authentification
    function useAuth() {
        onAuthStateChanged(auth, (user) => {
            if (user) {
                document.getElementById('user').innerText = `${user.email}`;
                const firstLetter = user.email.charAt(0).toUpperCase();
                const userInfoElement = document.getElementById('user-info');
                const userElement = document.getElementById('user-affiche');

                // Détermination de la couleur de fond en fonction de la première lettre de l'email
                let backgroundColor;
                if (firstLetter >= 'A' && firstLetter <= 'F') {
                    backgroundColor = 'black';
                } else if (firstLetter >= 'G' && firstLetter <= 'M') {
                    backgroundColor = 'blue';
                } else if (firstLetter >= 'N' && firstLetter <= 'S') {
                    backgroundColor = 'brown';
                } else {
                    backgroundColor = 'grey';
                }

                // Mise à jour du style de l'élément utilisateur
                userElement.innerText = firstLetter;
                userElement.style.backgroundColor = backgroundColor;
                userElement.style.color = 'white';
                userElement.style.width = '40px';
                userElement.style.height = '40px';
                userElement.style.borderRadius = '50%';
                userElement.style.display = 'flex';
                userElement.style.alignItems = 'center';
                userElement.style.justifyContent = 'center';
                userElement.style.border = '2px solid white';

                userInfoElement.innerText = firstLetter;
                userInfoElement.style.backgroundColor = backgroundColor;
                userInfoElement.style.color = 'white';
                userInfoElement.style.width = '30px';
                userInfoElement.style.height = '30px';
                userInfoElement.style.borderRadius = '50%';
                userInfoElement.style.display = 'flex';
                userInfoElement.style.alignItems = 'center';
                userInfoElement.style.justifyContent = 'center';

                // Récupération et affichage des utilisateurs
                get(usersRef).then((snapshot) => {
                    if (snapshot.exists()) {
                        const usersBody = document.getElementById('usersBody');
                        const users = snapshot.val();
                        usersBody.innerHTML = ''; // Clear previous results

                        // Compter le nombre d'utilisateurs
                        const userCount = Object.keys(users).length;
                        document.getElementById('userCount').innerText = userCount;

                        const usersPerPage = 10;
                        let currentPage = 1;
                        const totalPages = Math.ceil(userCount / usersPerPage);

                        function renderTable(page) {
                            usersBody.innerHTML = '';
                            const startIndex = (page - 1) * usersPerPage;
                            const endIndex = startIndex + usersPerPage;
                            const paginatedUsers = Object.keys(users).slice(startIndex, endIndex);

                            paginatedUsers.forEach((id) => {
                                const data = users[id];
                                const dateCreatFormatted = data.date_creat ? formatDate(data.date_creat) : 'N/A';
                                const row = `
                                    <tr>
                                        <td>${data.email}</td>
                                        <td>${data.name}</td>
                                        <td>${dateCreatFormatted}</td>
                                        <td>
                                           <a href="#" class="email-link" data-email="${data.email}">
                                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" fill="currentColor"><path d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381 14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026 10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z"></path></svg>
                                          </a>
                                        </td>
                                    </tr>`;
                                usersBody.insertAdjacentHTML('beforeend', row);
                            });

                            // Ajouter l'événement onclick dynamiquement
                            document.querySelectorAll('.email-link').forEach(link => {
                                link.addEventListener('click', (e) => {
                                    e.preventDefault();
                                    const email = e.currentTarget.getAttribute('data-email');
                                    saveEmail(email);
                                    window.location.href = "{{url('list_reunion')}}";
                                });
                            });

                            document.getElementById('previousPage').classList.toggle('disabled', page === 1);
                            document.getElementById('nextPage').classList.toggle('disabled', page === totalPages);
                        }

                        renderTable(currentPage);

                        document.getElementById('previousPage').addEventListener('click', () => {
                            if (currentPage > 1) {
                                currentPage--;
                                renderTable(currentPage);
                            }
                        });

                        document.getElementById('nextPage').addEventListener('click', () => {
                            if (currentPage < totalPages) {
                                currentPage++;
                                renderTable(currentPage);
                            }
                        });
                    } else {
                        console.log("Aucune donnée disponible.");
                    }
                });
            } else {
                window.location.href = "{{url('accueil')}}";
            }
        });
    }

    useAuth();
    updateReunionCount();
    updateReunionAboutiCount();

    function saveEmail(email) {
        sessionStorage.setItem('emailreunion', email);
    }

    document.getElementById('deconnexion').addEventListener('click', function() {
        sessionStorage.removeItem('email');
        sessionStorage.removeItem('emailreunion');
        sessionStorage.removeItem('code_reunion');
        window.location.href = '/home';
    });
</script>




</html>
