const formulario = document.getElementById("formRegistro");
const nombre = document.getElementById("nombre");
const correo = document.getElementById("correo");
const password = document.getElementById("password");
const confirmar = document.getElementById("confirmar");
const requisitos = document.getElementById("requisitosPassword");
const mensaje = document.getElementById("mensajeError");

password.addEventListener("focus", function () {
    requisitos.classList.remove("d-none");
});

password.addEventListener("blur", function () {
    if (password.value === "") {
        requisitos.classList.add("d-none");
    }
});

password.addEventListener("input", function () {

    const valor = password.value;

    actualizar("longitud", valor.length >= 8);
    actualizar("mayuscula", /[A-Z]/.test(valor));
    actualizar("minuscula", /[a-z]/.test(valor));
    actualizar("numero", /\d/.test(valor));
    actualizar("especial", /[@$!%*?&.#_-]/.test(valor));

});

function actualizar(id, valido){

    const elemento = document.getElementById(id);

    if(valido){

        elemento.innerHTML = "✅ " + elemento.textContent.substring(2);
        elemento.classList.remove("text-danger");
        elemento.classList.add("text-success");

    }else{

        elemento.innerHTML = "❌ " + elemento.textContent.substring(2);
        elemento.classList.remove("text-success");
        elemento.classList.add("text-danger");

    }

}

formulario.addEventListener("submit", function(event){

    mensaje.classList.add("d-none");

    const correoRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    const passwordRegex =
    /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.#_-]).{8,}$/;

    if(nombre.value.trim() === ""){

        event.preventDefault();
        mostrar("Debe ingresar el nombre.");
        return;

    }

    if(correo.value.trim() === ""){

        event.preventDefault();
        mostrar("Debe ingresar el correo.");
        return;

    }

    if(!correoRegex.test(correo.value)){

        event.preventDefault();
        mostrar("Ingrese un correo válido.");
        return;

    }

    if(password.value === ""){

        event.preventDefault();
        mostrar("Debe ingresar una contraseña.");
        return;

    }

    if(!passwordRegex.test(password.value)){

        event.preventDefault();
        mostrar("La contraseña no cumple con todos los requisitos.");
        return;

    }

    if(confirmar.value === ""){

        event.preventDefault();
        mostrar("Debe confirmar la contraseña.");
        return;

    }

    if(password.value !== confirmar.value){

        event.preventDefault();
        mostrar("Las contraseñas no coinciden.");
        return;

    }

});

function mostrar(texto){

    Swal.fire({

        toast: true,
        position: "top-end",
        icon: "warning",
        title: texto,
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true,

        didOpen: (toast) => {

            toast.addEventListener("mouseenter", Swal.stopTimer);
            toast.addEventListener("mouseleave", Swal.resumeTimer);

        }

    });

}