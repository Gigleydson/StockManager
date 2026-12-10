import './bootstrap';

// Script de controle do Modal de confirmação de exclusão
window.abrirModal = function (urlExclusao, nomeItem) {
    document.getElementById('deleteForm').action = urlExclusao;
    document.getElementById('modalItemName').textContent = nomeItem;
    document.getElementById('deleteModal').classList.add('active');
};

window.fecharModal = function () {
    document.getElementById('deleteModal').classList.remove('active');
};
