<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>RoomLive</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='style/main.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='style/lobby.css'>
</head>

<body>
      <div id="toast" class="toast"></div>
    <header id="nav">
        <div class="nav--list">
            <a href="{{url('home') }}">
                <h3 id="logo">
                    <img src="image/logo.png" alt="Site Logo">
                    <span>RoomLive</span>
                </h3>
            </a>
        </div>
    </header>

    <main id="room__lobby__container">
        <div id="form__container">
            <div id="form__container__header">
                <p>👋 Rejoindre une Réunion</p>
            </div>

            <form id="joindre">
                <div class="form__field__wrapper ">
                    <label>Votre nom</label>
                    <input type="text" id="nom" name="nom" required placeholder="Entrez votre nom ..." />
                </div>

                <div class="form__field__wrapper">
                    <label>Code de la Réunion</label>
                    <input type="text" id="codereunion" name="codereunion" required placeholder="Entrez le code de la salle..." />
                </div>

                <div class="form__field__wrapper">
                    <button type="submit">Aller à la Réunion 
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M13.025 1l-2.847 2.828 6.176 6.176h-16.354v3.992h16.354l-6.176 6.176 2.847 2.828 10.975-11z"/>
                        </svg>
                    </button>
                </div>
                <p id="datejour"></p>
                <p id="heuract"></p>
                
            </form>
        </div>
    </main>

    

</body>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js";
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
    const database = getDatabase();

        function showToast(message, type) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast ${type}`;
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 7000);
        }

    document.getElementById('joindre').addEventListener('submit', function(e) {
             e.preventDefault(); // Empêche l'envoi par GET du formulaire

            const nom = document.getElementById('nom').value;
            const codereunion = document.getElementById('codereunion').value;
        

            const currentDate = new Date().toISOString().split('T')[0].replace(/-/g, '/');
            const currentTime = new Date().toISOString().split('T')[1].slice(0, 5);


                const email = sessionStorage.getItem('email');

            const reunionsRef = ref(database, 'reunions');
            get(reunionsRef)
                .then((snapshot) => {
                    if (snapshot.exists()) {
                        const reunions = snapshot.val();
                        let found = false;
                        for (let key in reunions) {
                            let data = reunions[key];
                            const meetingDate = data.date.replace(/-/g, '/');
                            const meetingTime = data.heureouv;

                            // Vérifier que codereunion correspond
                            if (data.codereunion === codereunion) {
                                // Si l'email correspond, vérifier data.heure_debut_updated
                                if (data.email !== email) {
                                    if (!data.heure_debut_updated) {
                                        showToast("L' Organisateur n' pas encore en ligne  ." , 'error');
                                        continue; // Passer à l'itération suivante si heure_debut_updated n'est pas vrai
                                    }
                                }

                                // Vérifications sur la date et l'heure de la réunion
                                if (meetingDate === currentDate) {
                                    if (meetingTime <= currentTime) {
                                        found = true;
                                        sessionStorage.setItem('display_name', nom);
                                        sessionStorage.setItem('codereunion', codereunion);
                                        window.location.href = `/room?codereunion=${codereunion}`;
                                    } else {
                                        showToast("L'heure de la réunion n'est pas encore arrivée." , 'error');
                                    }
                                } else {
                                    showToast("La date de la réunion n'est pas encore arrivée." , 'error');
                                }
                                break;
                            }
                        }
                        
                    } else {
                        console.log("Aucune réunion trouvée.");
                    }
                })
                .catch((error) => {
                    console.error("Erreur lors de la récupération des données: ", error);
                });


    

            });

    document.addEventListener('DOMContentLoaded', function() {
            if (sessionStorage.getItem('Heure_debut')) {
                window.location.href = '/room';
            }
        });
</script>

</html>
