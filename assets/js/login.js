const formulario = document.getElementById("formLogin");

formulario.addEventListener("submit", function(event){

    const correo = document.getElementById("correo").value.trim();

    const password = document.getElementById("password").value;

    const correoRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(correo === ""){

        event.preventDefault();

        alert("Debe ingresar el correo.");

        return;

    }

    if(!correoRegex.test(correo)){

        event.preventDefault();

        alert("Correo inválido.");

        return;

    }

    if(password === ""){

        event.preventDefault();

        alert("Debe ingresar la contraseña.");

        return;

    }

});