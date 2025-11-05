<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulaire d'inscription</title>
  <link rel="stylesheet" href="">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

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

    .error-message {
      color: #d9534f;
      font-size: 14px;
      margin: 5px 0 0;
    }


    .toast {
      display: none;
      position: fixed;
      top: 20px;
      left: 70%;
      padding: 10px 20px;
      border-radius: 5px;
      color: #fff;
      font-size: 14px;
      z-index: 1000;
    }

    .toast.success {
      background-color: #5bc0de;
    }

    .toast.error {
      background-color: #d9534f;
    }

    .vous {
      color:  #0056b3;
      font-weight: 700;
      font-size: 13px;
    }

  </style>
</head>
<body>
  <div id="toast" class="toast"></div>
  <div class="form-container">
    <h2>Formulaire d'inscription</h2>
    <form method="post" id="createStudentForm">
      <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="name" required>
        <p class="error-message" id="errorname"></p>
      </div>
      <div class="form-group">
        <label>Email :</label>
        <input type="email" name="email" required>
        <p class="error-message" id="erroremail"></p>
      </div>
      <div class="form-group">
        <label for="password">Mot de passe :</label>
        <div class="password-toggle">
          <input type="password" id="password" name="password" required>
          <span id="toggle-password" class="toggle-password">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
              <path d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381 14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026 10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z"></path>
            </svg>
          </span>
          <p class="error-message" id="errorpass"></p>
        </div>
      </div>
      <div class="form-group">
        <button type="button" id="createStudentButton" value="SIGNUP">S'inscrire</button>
      </div>

      <div>
        <p>Vous avez déja un compte? <a class='vous' href="{{url('login')}}">Connectez-vous maintenant</a></p>
      </div>
    </form>
  </div>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js";
    import { getAuth, createUserWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-auth.js";
    import { getDatabase, ref, set } from "https://www.gstatic.com/firebasejs/10.12.5/firebase-database.js";
  
    const firebaseConfig = {
        apiKey: "{{ config('services.firebase.apikey') }}",
        authDomain: "{{ config('services.firebase.authDomain') }}",
        projectId: "{{ config('services.firebase.projectId') }}",
        storageBucket: "{{ config('services.firebase.storageBucket') }}",
        messagingSenderId: "{{ config('services.firebase.messagingSenderId') }}",
        appId: "{{ config('services.firebase.appId') }}",
        measurementId: "{{ config('services.firebase.measurementId') }}",
        databaseURL: "{{ config('services.firebase.databaseURL') }}",
    };
  
    // Initialize Firebase
    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);
    const database = getDatabase(app);
  
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggle-password');
  
    toggleButton.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      toggleButton.innerHTML = type === 'password' ?
      `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
          <path d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381 14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026 10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z"></path>
        </svg>` :
      `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
        <path d="M17.8827 19.2968C16.1814 20.3755 14.1638 21.0002 12.0003 21.0002C6.60812 21.0002 2.12215 17.1204 1.18164 12.0002C1.61832 9.62282 2.81932 7.5129 4.52047 5.93457L1.39366 2.80777L2.80788 1.39355L22.6069 21.1925L21.1927 22.6068L17.8827 19.2968ZM5.9356 7.3497C4.60673 8.56015 3.6378 10.1672 3.22278 12.0002C4.14022 16.0521 7.7646 19.0002 12.0003 19.0002C13.5997 19.0002 15.112 18.5798 16.4243 17.8384L14.396 15.8101C13.7023 16.2472 12.8808 16.5002 12.0003 16.5002C9.51498 16.5002 7.50026 14.4854 7.50026 12.0002C7.50026 11.1196 7.75317 10.2981 8.19031 9.60442L5.9356 7.3497ZM12.9139 14.328L9.67246 11.0866C9.5613 11.3696 9.50026 11.6777 9.50026 12.0002C9.50026 13.3809 10.6196 14.5002 12.0003 14.5002C12.3227 14.5002 12.6309 14.4391 12.9139 14.328ZM20.8068 16.5925L19.376 15.1617C20.0319 14.2268 20.5154 13.1586 20.7777 12.0002C19.8603 7.94818 16.2359 5.00016 12.0003 5.00016C11.1544 5.00016 10.3329 5.11773 9.55249 5.33818L7.97446 3.76015C9.22127 3.26959 10.5793 3.00016 12.0003 3.00016C17.3924 3.00016 21.8784 6.87992 22.8189 12.0002C22.5067 13.6998 21.8038 15.2628 20.8068 16.5925ZM11.7229 7.50857C11.8146 7.50299 11.9071 7.50016 12.0003 7.50016C14.4855 7.50016 16.5003 9.51488 16.5003 12.0002C16.5003 12.0933 16.4974 12.1858 16.4919 12.2775L11.7229 7.50857Z"></path>
      </svg>`;
    });
  
    const createStudentButton = document.getElementById('createStudentButton');
    createStudentButton.addEventListener('click', submitForm);
  
    function showToast(message, type) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.className = `toast ${type}`;
      toast.style.display = 'block';
      setTimeout(() => {
        toast.style.display = 'none';
      }, 3000);
    }
  
    function setError(elementId, message) {
      const element = document.getElementById(elementId);
      element.textContent = message;
    }
  
    async function submitForm() {
      const form = document.getElementById('createStudentForm');
      const email = form.email.value;
      const password = form.password.value;
      const name = form.name.value;
  
      // Clear previous error messages
      setError('errorname', '');
      setError('erroremail', '');
      setError('errorpass', '');
  
      // Validation
      let valid = true;
      if (name.trim() === '') {
        setError('errorname', 'Le nom est requis.');
        valid = false;
      }
      if (email.trim() === '') {
        setError('erroremail', 'L\'email est requis.');
        valid = false;
      }
      if (password.trim() === '') {
        setError('errorpass', 'Le mot de passe est requis.');
        valid = false;
      }
  
      if (!valid) return;
  
      try {
        // Create a new user with email and password
        const userCredential = await createUserWithEmailAndPassword(auth, email, password);
        const user = userCredential.user;
  
        // Get the current date in GMT
        const date_creat = new Date().toISOString();
  
        // Store additional user information in the database
        await set(ref(database, 'users/' + user.uid), {
          name: name,
          email: email,
          date_creat: date_creat
        });
  
        // Show success toast and redirect
        showToast('Inscription réussie ! Redirection...', 'success');
        setTimeout(() => {
          window.location.href = "/login";
        }, 3000);
      } catch (error) {
        // Show error toast
        showToast(`Erreur : ${error.message}`, 'error');
      }
    }
  </script>
  
</body>
</html>
