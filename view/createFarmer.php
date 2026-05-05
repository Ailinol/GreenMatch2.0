<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GreenMatch — Cadastro de Agricultor</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="/view/CSS/createFarmer.css"/>
</head>
<body>

  <!-- HEADER -->
  <header>
    <a href="home.html" class="logo">
      <div class="logo-dot"></div>GreenMatch
    </a>
    <nav>
      <a href="home.html">Início</a>
      <a href="mercado.html">Mercado</a>
      <a href="#" class="active">Cadastro</a>
    </nav>
    <a href="login.html" class="btn-login">Já tenho conta</a>
  </header>

  <!-- HERO DO FORMULÁRIO -->
  <div class="form-hero">
    <div class="hero-left">
      <div class="hero-tag">
        <div class="live-dot"></div>
        Junte-se a +142 agricultores
      </div>
      <h1>Leve a sua<br>colheita ao <em>mercado</em></h1>
      <p class="hero-sub">Registe-se gratuitamente e comece a vender os seus produtos directamente aos consumidores de Maputo.</p>

      <div class="beneficios">
        <div class="ben-item">
          <div class="ben-icon">✦</div>
          <div>
            <div class="ben-title">Sem intermediários</div>
            <div class="ben-sub">Venda directamente ao consumidor</div>
          </div>
        </div>
        <div class="ben-item">
          <div class="ben-icon">◈</div>
          <div>
            <div class="ben-title">Preços justos</div>
            <div class="ben-sub">Defina os seus próprios preços</div>
          </div>
        </div>
        <div class="ben-item">
          <div class="ben-icon">❋</div>
          <div>
            <div class="ben-title">Visibilidade total</div>
            <div class="ben-sub">Alcance clientes em toda a cidade</div>
          </div>
        </div>
      </div>
    </div>

    <div class="form-card">
      <!-- INDICADOR DE PASSOS -->
      <div class="steps">
        <div class="step active" id="step-ind-1">
          <div class="step-circle">1</div>
          <div class="step-label">Conta</div>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step-ind-2">
          <div class="step-circle">2</div>
          <div class="step-label">Perfil</div>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step-ind-3">
          <div class="step-circle">3</div>
          <div class="step-label">Localização</div>
        </div>
      </div>

      <form id="formCadastro" novalidate>

        <!-- PASSO 1: DADOS DA CONTA -->
        <div class="form-passo active" id="passo-1">
          <div class="passo-header">
            <h2>Dados da conta</h2>
            <p>Informações para acesso ao sistema</p>
          </div>

          <div class="campo-grupo">
            <label for="nome">Nome completo</label>
            <div class="input-wrap">
              <span class="input-icon">◉</span>
              <input type="text" id="nome" name="nome" placeholder="Ex: António Machava" autocomplete="name"/>
            </div>
            <div class="campo-erro" id="erro-nome"></div>
          </div>

          <div class="campo-grupo">
            <label for="email">Endereço de email</label>
            <div class="input-wrap">
              <span class="input-icon">✉</span>
              <input type="email" id="email" name="email" placeholder="exemplo@email.com" autocomplete="email"/>
            </div>
            <div class="campo-erro" id="erro-email"></div>
          </div>

          <div class="campo-grupo">
            <label for="contacto">Número de contacto</label>
            <div class="input-wrap">
              <span class="input-icon prefix-fix">+258</span>
              <input type="tel" id="contacto" name="contacto" placeholder="84 000 0000" class="has-prefix" autocomplete="tel"/>
            </div>
            <div class="campo-erro" id="erro-contacto"></div>
          </div>

          <div class="campo-row">
            <div class="campo-grupo">
              <label for="senha">Senha</label>
              <div class="input-wrap">
                <span class="input-icon">⬡</span>
                <input type="password" id="senha" name="senha" placeholder="Mínimo 8 caracteres"/>
                <button type="button" class="toggle-pw" onclick="togglePw('senha', this)">◎</button>
              </div>
              <div class="campo-erro" id="erro-senha"></div>
            </div>
            <div class="campo-grupo">
              <label for="confirmar">Confirmar senha</label>
              <div class="input-wrap">
                <span class="input-icon">⬡</span>
                <input type="password" id="confirmar" name="confirmar" placeholder="Repetir senha"/>
                <button type="button" class="toggle-pw" onclick="togglePw('confirmar', this)">◎</button>
              </div>
              <div class="campo-erro" id="erro-confirmar"></div>
            </div>
          </div>

          <!-- Barra de força da senha -->
          <div class="forca-wrap" id="forca-wrap">
            <div class="forca-label">Força da senha: <span id="forca-txt">—</span></div>
            <div class="forca-bar">
              <div class="forca-fill" id="forca-fill"></div>
            </div>
          </div>

          <button type="button" class="btn-next" onclick="irParaPasso(2)">
            Continuar <span class="btn-arrow">→</span>
          </button>
        </div>

        <!-- PASSO 2: PERFIL AGRÍCOLA -->
        <div class="form-passo" id="passo-2">
          <div class="passo-header">
            <h2>Perfil agrícola</h2>
            <p>Conte-nos sobre a sua produção</p>
          </div>

          <div class="campo-grupo">
            <label>Tipo de cultura principal</label>
            <div class="cultura-grid" id="culturaGrid">
              <div class="cultura-card" onclick="selCultura(this)" data-val="Hortícolas">
                <div class="cultura-ic">🥬</div>
                <div class="cultura-nome">Hortícolas</div>
              </div>
              <div class="cultura-card" onclick="selCultura(this)" data-val="Frutas">
                <div class="cultura-ic">🍋</div>
                <div class="cultura-nome">Frutas</div>
              </div>
              <div class="cultura-card" onclick="selCultura(this)" data-val="Tubérculos">
                <div class="cultura-ic">🍠</div>
                <div class="cultura-nome">Tubérculos</div>
              </div>
              <div class="cultura-card" onclick="selCultura(this)" data-val="Cereais e Grãos">
                <div class="cultura-ic">🌾</div>
                <div class="cultura-nome">Cereais</div>
              </div>
              <div class="cultura-card" onclick="selCultura(this)" data-val="Ervas e Especiarias">
                <div class="cultura-ic">🌿</div>
                <div class="cultura-nome">Ervas</div>
              </div>
              <div class="cultura-card" onclick="selCultura(this)" data-val="Produtos de Quintal">
                <div class="cultura-ic">🥚</div>
                <div class="cultura-nome">Quintal</div>
              </div>
            </div>
            <input type="hidden" id="cultura_principal" name="cultura_principal"/>
            <div class="campo-erro" id="erro-cultura"></div>
          </div>

          <div class="campo-grupo">
            <label for="bio">Descrição da sua exploração <span class="label-opt">(opcional)</span></label>
            <div class="textarea-wrap">
              <textarea id="bio" name="bio" rows="4"
                placeholder="Ex: Tenho uma machamba de 2 hectares no Zimpeto, especializada em hortaliças frescas cultivadas de forma natural..."></textarea>
              <div class="char-count"><span id="bioCount">0</span>/300</div>
            </div>
          </div>

          <div class="btn-row">
            <button type="button" class="btn-back" onclick="irParaPasso(1)">← Voltar</button>
            <button type="button" class="btn-next" onclick="irParaPasso(3)">
              Continuar <span class="btn-arrow">→</span>
            </button>
          </div>
        </div>

        <!-- PASSO 3: LOCALIZAÇÃO -->
        <div class="form-passo" id="passo-3">
          <div class="passo-header">
            <h2>Localização</h2>
            <p>Onde fica a sua machamba?</p>
          </div>

          <div class="campo-grupo">
            <label for="provincia">Província</label>
            <div class="input-wrap select-wrap">
              <span class="input-icon">◍</span>
              <select id="provincia" name="provincia" onchange="carregarDistritos()">
                <option value="">Seleccione a província</option>
                <option value="1">Maputo Cidade</option>
                <option value="2">Maputo Província</option>
                <option value="3">Gaza</option>
                <option value="4">Inhambane</option>
                <option value="5">Sofala</option>
                <option value="6">Manica</option>
                <option value="7">Tete</option>
                <option value="8">Zambézia</option>
                <option value="9">Nampula</option>
                <option value="10">Cabo Delgado</option>
                <option value="11">Niassa</option>
              </select>
              <span class="select-arrow">▾</span>
            </div>
            <div class="campo-erro" id="erro-provincia"></div>
          </div>

          <div class="campo-grupo">
            <label for="distrito">Distrito</label>
            <div class="input-wrap select-wrap" id="distrito-wrap">
              <span class="input-icon">◍</span>
              <select id="distrito" name="distrito" disabled>
                <option value="">Seleccione primeiro a província</option>
              </select>
              <span class="select-arrow">▾</span>
            </div>
            <div class="campo-erro" id="erro-distrito"></div>
          </div>

          <div class="campo-grupo">
            <label for="bairro">Bairro <span class="label-opt">(opcional)</span></label>
            <div class="input-wrap">
              <span class="input-icon">◎</span>
              <input type="text" id="bairro" name="bairro" placeholder="Ex: Zimpeto, Hulene, Machava..."/>
            </div>
          </div>

          <!-- RESUMO ANTES DE SUBMETER -->
          <div class="resumo-card" id="resumoCard">
            <div class="resumo-titulo">Resumo do cadastro</div>
            <div class="resumo-linha"><span class="resumo-chave">Nome</span><span class="resumo-val" id="r-nome">—</span></div>
            <div class="resumo-linha"><span class="resumo-chave">Email</span><span class="resumo-val" id="r-email">—</span></div>
            <div class="resumo-linha"><span class="resumo-chave">Cultura</span><span class="resumo-val" id="r-cultura">—</span></div>
            <div class="resumo-linha"><span class="resumo-chave">Localização</span><span class="resumo-val" id="r-local">—</span></div>
          </div>

          <div class="termos">
            <label class="check-label">
              <input type="checkbox" id="termos" name="termos"/>
              <span class="check-box"></span>
              <span>Aceito os <a href="#">Termos de Uso</a> e a <a href="#">Política de Privacidade</a> do GreenMatch</span>
            </label>
            <div class="campo-erro" id="erro-termos"></div>
          </div>

          <div class="btn-row">
            <button type="button" class="btn-back" onclick="irParaPasso(2)">← Voltar</button>
            <button type="submit" class="btn-submit" id="btnSubmit">
              <span class="btn-submit-txt">Criar conta</span>
              <span class="btn-submit-ic">✦</span>
            </button>
          </div>
        </div>

      </form>

      <!-- ESTADO DE SUCESSO -->
      <div class="sucesso-estado" id="sucessoEstado">
        <div class="sucesso-ic">✓</div>
        <h2>Conta criada com sucesso!</h2>
        <p>Bem-vindo ao GreenMatch, <strong id="sucesso-nome"></strong>.<br>Já pode começar a publicar os seus produtos.</p>
        <div class="sucesso-id" id="sucesso-id">ID #GM-0000</div>
        <a href="dashboard.html" class="btn-dashboard">Ir para o meu painel →</a>
      </div>
    </div>
  </div>

  <!-- TOAST -->
  <div class="toast" id="toast">
    <div class="t-dot"></div>
    <span id="tMsg">Mensagem</span>
  </div>

  <script src="/view/JS/createFarmer.js"></script>
</body>
</html>