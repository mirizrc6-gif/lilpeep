//Validar registro
function validarRegistro (){
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;

    //Validar correo
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert("Por favor ingresa un correo con formato valido.");
        return false; //Cancelar cambio
    }

    //Validar password
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{6,}$/;
    if (!passwordRegex.test(password)){
        alert("La pass debe de tener un minimo de 6 caracteres, una mayus, una minus y un numero.");
        return false; //cancelar envio 
    }
    //Enviar datos
    return true;
    }

