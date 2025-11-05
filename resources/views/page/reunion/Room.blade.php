<!DOCTYPE html>
<html>

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>RoomLive</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='style/main.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='style/room.css'>

</head>

<body>

    <header id="nav">
        <div class="nav--list">
            <button id="members__button">
                     <strong id="members__count"></strong>   
            </button>
        </div>


        <span id="user-role">Role</span>
        
        <div id="nav__links">
            <button id="chat__button">
                <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd"
                    fill="#ede0e0" clip-rule="evenodd">
                    <path d="M24 20h-3v4l-5.333-4h-7.667v-4h2v2h6.333l2.667 2v-2h3v-8.001h-2v-2h4v12.001zm-15.667-6l-5.333 4v-4h-3v-14.001l18 .001v14h-9.667zm-6.333-2h3v2l2.667-2h8.333v-10l-14-.001v10.001z" />
                </svg>
            </button>
           
        </div>
        <p id="dure_demarrage"></p>
    </header>

    <main class="container">
        <div id="room__container">

            <section id="members__container">

                <div id="members__header">
                    <p>Participants</p>
                   
                </div>

                <div id="member__list">

                </div>

            </section>

            <section id="stream__container">

                <div id="stream__box"></div>

                <div id="streams__container">
                  

                </div>

                <div class="stream__actions">
                    <button id="camera-btn" class="active">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M5 4h-3v-1h3v1zm10.93 0l.812 1.219c.743 1.115 1.987 1.781 3.328 1.781h1.93v13h-20v-13h3.93c1.341 0 2.585-.666 3.328-1.781l.812-1.219h5.86zm1.07-2h-8l-1.406 2.109c-.371.557-.995.891-1.664.891h-5.93v17h24v-17h-3.93c-.669 0-1.293-.334-1.664-.891l-1.406-2.109zm-11 8c0-.552-.447-1-1-1s-1 .448-1 1 .447 1 1 1 1-.448 1-1zm7 0c1.654 0 3 1.346 3 3s-1.346 3-3 3-3-1.346-3-3 1.346-3 3-3zm0-2c-2.761 0-5 2.239-5 5s2.239 5 5 5 5-2.239 5-5-2.239-5-5-5z"/></svg>
                    </button>
                    <button id="mic-btn" >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 2c1.103 0 2 .897 2 2v7c0 1.103-.897 2-2 2s-2-.897-2-2v-7c0-1.103.897-2 2-2zm0-2c-2.209 0-4 1.791-4 4v7c0 2.209 1.791 4 4 4s4-1.791 4-4v-7c0-2.209-1.791-4-4-4zm8 9v2c0 4.418-3.582 8-8 8s-8-3.582-8-8v-2h2v2c0 3.309 2.691 6 6 6s6-2.691 6-6v-2h2zm-7 13v-2h-2v2h-4v2h10v-2h-4z"/></svg>
                    </button>
                    <button id="screen-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M0 1v17h24v-17h-24zm22 15h-20v-13h20v13zm-6.599 4l2.599 3h-12l2.599-3h6.802z"/></svg>
                    </button>
                    <button id="leave-btn" style="background-color: #FF5050;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M16 10v-5l8 7-8 7v-5h-8v-4h8zm-16-8v20h14v-2h-12v-16h12v-2h-14z"/></svg>
                    </button>
                   <button id="quit-button" style="display: none;">
                        <a href="/dashboard">
                            <span class="quit">quitter</span>
                        </a>
                    </button>



                   
                </div>
                
                <button id="join-btn">Joindre Stream</button>
               
            </section>

            <section id="messages__container">

                <div id="messages"> </div>

                <form id="message__form">
                    <input type="text" name="message" placeholder="Send a message...." />
                </form>

            </section>
        </div>
    </main>

</body>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js";
    import { getAuth } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-auth.js";
    import { getDatabase, ref, get , update} from "https://www.gstatic.com/firebasejs/10.12.5/firebase-database.js";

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


        
        function getCurrentTimeString() {
            const now = new Date();
            const hours = String(now.getUTCHours()).padStart(2, '0');
            const minutes = String(now.getUTCMinutes()).padStart(2, '0');
            const seconds = String(now.getUTCSeconds()).padStart(2, '0');
            return `${hours}:${minutes}:${seconds}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const email = sessionStorage.getItem('email');
            const userRoleElement = document.getElementById('user-role');
           const quitButton = document.getElementById('quit-button');
           const Heure_d = sessionStorage.getItem('Heure_debut');
            const codeReunion = sessionStorage.getItem('codereunion');
            
        
            if (codeReunion && email) {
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
                        
                        // Vérifier si l'update a déjà été effectué
                        get(matchingReunionRef).then((reunionSnapshot) => {
                            if (reunionSnapshot.exists() && !reunionSnapshot.val().heure_debut_updated) {
                                update(matchingReunionRef, {
                                    heure_debut: getCurrentTimeString(),
                                    heure_debut_updated: true // Marqueur pour indiquer que l'update a été fait
                                })
                                .then(() => {
                                    console.log('Heure_debut mise à jour avec succès.');
                                })
                                .catch((error) => {
                                    console.error('Erreur lors de la mise à jour de Heure_debut:', error);
                                });
                            } else {
                                console.log('Heure_debut a déjà été mise à jour ou réunion non trouvée.');
                            }
                        }).catch((error) => {
                            console.error('Erreur lors de la vérification de l\'heure_debut:', error);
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


        // Vérifier le rôle de l'utilisateur
        const reunionsRef = ref(database, 'reunions');
            get(reunionsRef).then((snapshot) => {
                if (snapshot.exists()) {
                    const reunions = snapshot.val();
                    let found = false;

                    for (let key in reunions) {
                        let data = reunions[key];
                        const userEmail = data.email;
                        

                        if (userEmail === email) {
                            userRoleElement.textContent = 'ORGANISATEUR';

                             quitButton.style.display = 'block';

                            if (!sessionStorage.getItem('Heure_debut')) {
                                const timeString = getCurrentTimeString();
                                sessionStorage.setItem('Heure_debut', timeString);
                            }

                            found = true;
                            break;
                        }
                    }
                    if (!found) {
                        userRoleElement.textContent = 'PARTICIPANT';
                         quitButton.style.display = 'none';
                    }
                } else {
                    console.log("Aucune réunion trouvée.");
                }
            }).catch((error) => {
                console.error("Erreur lors de la récupération des données: ", error);
            });
        });

    const codeReunion = sessionStorage.getItem('codereunion');

    const reunionsRef = ref(database, 'reunions');
   get(reunionsRef).then((snapshot) => {
        if (snapshot.exists()) {
            const reunions = snapshot.val();
            let found = false;

            for (let key in reunions) {
                let data = reunions[key];
                const codereunion = data.codereunion;
                
                // Vérifier si le code réunion correspond
                if (codereunion === codeReunion) {
                    found = true;
                    const Heure_d = data.heure_debut;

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
                        }

                        // Déclencher le décompte
                        setInterval(updateDureDemarrage, 1000);
                        updateDureDemarrage();
                    }
                    break; // Sortir de la boucle après avoir trouvé le code réunion
                }
            }

            if (!found) {
                console.log("Aucune réunion trouvée avec le code donné.");
            }
        } else {
            console.log("Aucune réunion trouvée.");
        }
        }).catch((error) => {
            console.error("Erreur lors de la récupération des données des réunions :", error);
    });

    
          
</script>


<script src="https://download.agora.io/sdk/release/AgoraRTC_N-4.20.2.js"></script>
<script type="text/javascript" src="js/agora-rtm-sdk-1.4.4.js"></script>
<script type="text/javascript" src="js/room.js"></script>
<script type="text/javascript" src="js/room_rtm.js"></script>
<script type="text/javascript" src="js/room_rtc.js"></script>


</html> 