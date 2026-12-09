import './bootstrap';

// Script de controle do Modal de confirmação de exclusão
window.abrirModal = function (urlExclusao, nomeProduto) {
    document.getElementById('deleteForm').action = urlExclusao;
    document.getElementById('modalProductName').textContent = nomeProduto;
    document.getElementById('deleteModal').classList.add('active');
};

window.fecharModal = function () {
    document.getElementById('deleteModal').classList.remove('active');
};
