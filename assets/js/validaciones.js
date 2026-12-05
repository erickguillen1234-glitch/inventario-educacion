function validarCedulaEcuatorianaJS(cedula) {
    if (!/^\d{10}$/.test(cedula)) {
        return false;
    }

    const provincia = parseInt(cedula.substring(0, 2), 10);
    if (provincia < 1 || provincia > 24) {
        return false;
    }

    const tercerDigito = parseInt(cedula.charAt(2), 10);
    if (tercerDigito >= 6) {
        return false;
    }

    const coeficientes = [2, 1, 2, 1, 2, 1, 2, 1, 2];
    let suma = 0;

    for (let i = 0; i < 9; i++) {
        let valor = parseInt(cedula.charAt(i), 10) * coeficientes[i];
        if (valor >= 10) {
            valor -= 9;
        }
        suma += valor;
    }

    const digitoVerificador = (10 - (suma % 10)) % 10;
    return digitoVerificador === parseInt(cedula.charAt(9), 10);
}

document.addEventListener('DOMContentLoaded', () => {
    // Forzar mayúsculas en tiempo real para nom_bien y otros campos marcados
    document.querySelectorAll('.uppercase-input').forEach((input) => {
        input.addEventListener('input', () => {
            const start = input.selectionStart;
            const end = input.selectionEnd;
            input.value = input.value.toUpperCase();
            if (start !== null && end !== null) {
                input.setSelectionRange(start, end);
            }
        });
    });

    // Validación de cédula ecuatoriana en formularios de propietarios
    const cedulaInput = document.getElementById('ced_propietario');
    const formPropietario = document.getElementById('formPropietario');

    if (cedulaInput && formPropietario) {
        const validarCampoCedula = () => {
            const valor = cedulaInput.value.trim();
            if (!validarCedulaEcuatorianaJS(valor)) {
                cedulaInput.setCustomValidity('Ingrese una cédula ecuatoriana válida de 10 dígitos.');
                cedulaInput.classList.add('is-invalid');
                cedulaInput.classList.remove('is-valid');
                return false;
            }
            cedulaInput.setCustomValidity('');
            cedulaInput.classList.remove('is-invalid');
            cedulaInput.classList.add('is-valid');
            return true;
        };

        cedulaInput.addEventListener('input', () => {
            cedulaInput.value = cedulaInput.value.replace(/\D/g, '').slice(0, 10);
            if (cedulaInput.value.length === 10) {
                validarCampoCedula();
            } else {
                cedulaInput.setCustomValidity('La cédula debe tener exactamente 10 dígitos.');
                cedulaInput.classList.remove('is-valid');
            }
        });

        formPropietario.addEventListener('submit', (event) => {
            if (!validarCampoCedula()) {
                event.preventDefault();
                event.stopPropagation();
                cedulaInput.reportValidity();
            }
        });
    }
});
