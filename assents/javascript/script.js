// --- MÁSCARA DO TELEFONE ---
function handlePhone(event) {
    let input = event.target;
    input.value = phoneMask(input.value);
}

function phoneMask(value) {
    if (!value) return "";
    value = value.replace(/\D/g, ""); 
    value = value.replace(/(\d{2})(\d)/, "($1) $2"); 
    value = value.replace(/(\d{5})(\d)/, "$1-$2"); 
    return value;
}

// --- VALIDAÇÃO DE SENHA ---
document.querySelector('form').addEventListener('submit', function(event) {
    const senha = document.getElementById('senha').value;
    const confirmarSenha = document.getElementById('confirmar-senha').value;

    if (senha !== confirmarSenha) {
        event.preventDefault(); 
        alert("As senhas não coincidem! Por favor, verifique.");
    }
});