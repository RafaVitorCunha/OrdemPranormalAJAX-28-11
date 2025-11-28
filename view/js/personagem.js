// view/js/personagem.js (versão com proteção contra duplicatas e logs)
document.addEventListener("DOMContentLoaded", function () {
  console.log("personagem.js carregado");

  const container = document.getElementById("cardsPersonagens");

  function carregarPersonagens() {
    console.log("carregarPersonagens() chamado");
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "api/personagem_api.php?acao=listar", true);
    xhr.onload = function () {
      if (xhr.status === 200) {
        let personagens;
        try {
          personagens = JSON.parse(xhr.responseText);
        } catch (e) {
          console.error("Resposta JSON inválida:", e, xhr.responseText);
          container.innerHTML = '<div class="alert alert-danger">Erro ao carregar personagens.</div>';
          return;
        }

        container.innerHTML = "";

        if (!Array.isArray(personagens) || personagens.length === 0) {
          container.innerHTML = `
            <div class="alert alert-info">
              Eita! Tu não tem nenhum personagem cadastrado ainda.
              <a href="index.php?rota=personagem&acao=inserir" class="btn btn-primary btn-sm ms-2">Cadastrar personagem</a>
            </div>
          `;
          return;
        }

        //  garantir unicidade por id antes de renderizar
        const seen = new Set();
        personagens.forEach(p => {
          if (!p || typeof p.id === 'undefined') return;
          if (seen.has(String(p.id))) {
            console.warn("Ignorando personagem duplicado no JSON:", p.id);
            return;
          }
          seen.add(String(p.id));
          criarCards(p);
        });
      } else {
        console.error("Erro na requisição listar:", xhr.status);
      }
    };
    xhr.onerror = function () {
      console.error("Erro de rede ao chamar API listar");
    };
    xhr.send();
  }

  function criarCards(p) {
    // Proteção extra: se já existe card para esse id, não criar novamente
    if (container.querySelector(`[data-personagem-id="${p.id}"]`)) {
      console.warn("Card já existe para id:", p.id);
      return;
    }

    const row = document.createElement("div");
    row.className = "d-flex flex-wrap gap-3 mb-3";
    // marca a row com o id do personagem para evitar duplicatas
    row.setAttribute("data-personagem-id", p.id);

    // busca imagem e sugestão via API
    const xhrImg = new XMLHttpRequest();
    xhrImg.open("GET", "api/personagem_api.php?acao=imagem&id=" + encodeURIComponent(p.id), true);
    xhrImg.onload = function () {
      if (xhrImg.status === 200) {
        let data;
        try {
          data = JSON.parse(xhrImg.responseText);
        } catch (e) {
          console.error("Resposta JSON inválida (imagem):", e, xhrImg.responseText);
          data = { imagem: "arquivos/placeholder.png", sugestao: "arquivos/sugestao_default.jpg" };
        }

        // cria os dois cards (imagem e sugestão)
        const cardImg = criarCard(p, data.imagem || "arquivos/placeholder.png", "Imagem do personagem");
        const cardSug = criarCard(p, data.sugestao || "arquivos/sugestao_default.jpg", "Imagem sugerida");

        row.appendChild(cardImg);
        row.appendChild(cardSug);

        container.appendChild(row);
      } else {
        console.error("Erro ao carregar imagem para id", p.id, xhrImg.status);
        // mesmo em erro, adiciona um row com placeholder para manter consistência
        const cardImg = criarCard(p, "arquivos/placeholder.png", "Imagem do personagem");
        row.appendChild(cardImg);
        row.appendChild(cardSug);
        container.appendChild(row);
      }
    };
    xhrImg.onerror = function () {
      console.error("Erro de rede ao buscar imagem para id", p.id);
      const cardImg = criarCard(p, "arquivos/placeholder.png", "Imagem do personagem");
      const cardSug = criarCard(p, "arquivos/sugestao_default.jpg", "Imagem sugerida");
      row.appendChild(cardImg);
      row.appendChild(cardSug);
      container.appendChild(row);
    };
    xhrImg.send();
  }

  function criarCard(p, src, subtitulo) {
    const card = document.createElement("div");
    card.className = "card";
    card.style.width = "18rem";

    const img = document.createElement("img");
    img.src = src;
    img.alt = p.nome;
    img.className = "card-img-top";
    card.appendChild(img);

    const body = document.createElement("div");
    body.className = "card-body";

    const title = document.createElement("h5");
    title.className = "card-title";
    title.textContent = p.nome;

    const sub = document.createElement("h6");
    sub.className = "card-subtitle mb-2 text-muted";
    sub.textContent = subtitulo;

    const info1 = document.createElement("p");
    info1.className = "card-text";
    info1.textContent = `Idade: ${p.idade} | NEX: ${p.nex}`;

    const info2 = document.createElement("p");
    info2.className = "card-text";
    info2.innerHTML = `<strong>${p.classe}</strong> — ${p.origem}`;

    const info3 = document.createElement("p");
    info3.className = "card-text";
    info3.textContent = p.historia;

    const actions = document.createElement("div");
    actions.className = "d-flex gap-2";

    const btnAlterar = document.createElement("a");
    btnAlterar.href = `index.php?rota=personagem&acao=alterar&id=${encodeURIComponent(p.id)}`;
    btnAlterar.className = "btn btn-sm btn-warning";
    btnAlterar.textContent = "Alterar";

    const btnExcluir = document.createElement("a");
    btnExcluir.href = `index.php?rota=personagem&acao=excluir&id=${encodeURIComponent(p.id)}`;
    btnExcluir.className = "btn btn-sm btn-danger";
    btnExcluir.textContent = "Excluir";

    actions.appendChild(btnAlterar);
    actions.appendChild(btnExcluir);

    body.appendChild(title);
    body.appendChild(sub);
    body.appendChild(info1);
    body.appendChild(info2);
    body.appendChild(info3);
    body.appendChild(actions);

    card.appendChild(body);

    return card;
  }

  // inicializa
  carregarPersonagens();
});
