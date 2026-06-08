// Confirmação ao excluir um produto
function confirmarExclusao(event) {
  if (!confirm("Tem certeza que deseja excluir este produto?")) {
    event.preventDefault();
    return false;
  }
  return true;
}

// Validação simples do formulário de cadastro/edição
function validarFormulario(form) {
  const nome = form.nome.value.trim();
  const categoria = form.categoria.value.trim();
  const quantidade = parseInt(form.quantidade.value, 10);
  const preco = parseFloat(form.preco.value);

  if (nome.length < 2) {
    alert("Informe um nome válido para o produto.");
    form.nome.focus();
    return false;
  }
  if (categoria === "") {
    alert("Selecione ou informe a categoria.");
    form.categoria.focus();
    return false;
  }
  if (isNaN(quantidade) || quantidade < 0) {
    alert("Quantidade deve ser um número maior ou igual a zero.");
    form.quantidade.focus();
    return false;
  }
  if (isNaN(preco) || preco < 0) {
    alert("Preço deve ser um valor válido.");
    form.preco.focus();
    return false;
  }
  return true;
}

// Faz a mensagem de sucesso/erro sumir após 4 segundos
document.addEventListener("DOMContentLoaded", () => {
  const msg = document.querySelector(".msg");
  if (msg) {
    setTimeout(() => {
      msg.style.transition = "opacity .5s";
      msg.style.opacity = "0";
      setTimeout(() => msg.remove(), 500);
    }, 4000);
  }
});
