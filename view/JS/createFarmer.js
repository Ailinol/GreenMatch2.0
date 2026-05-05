document.addEventListener('DOMContentLoaded', function() {

    //ELEMENTOS DO FORMULARIO
    const form = document.getElementById('formCadastro');
    const passos = document.querySelectorAll('.form-passo');
    const indicadores = document.querySelectorAll('.step');

    const campoNome =  document.getElementById('nome');
    const campoEmail =  document.getElementById('email');
    const campoContacto =  document.getElementById('contacto');
    const campoSenha = document.getElementById('senha');
    const campoConfirmarSenha = document.getElementById('confirmar');
    const campoCulturaID = document.getElementById('cultura_principal');
    const campoDescricao = document.getElementById('bio');
    const campoProvincia = document.getElementById('provincia');
    const campoDistrito = document.getElementById('distrito');
    const campoBairro = document.getElementById('bairro');
    const campoTermos = document.getElementById('termos');
    
    // Campos de resumo
    const resumoNome = document.getElementById('r-nome');
    const resumoEmail = document.getElementById('r-email');
    const resumoCultura = document.getElementById('r-cultura');
    const resumoLocal = document.getElementById('r-local');
    
    // Toast
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('tMsg');

    let passoActual = 1;
    let dados = {
        nome: '',
        email: '',
        contacto: '',
        senha: '',
        cultura: '',
        descricao: '',
        provincia: '',
        distrito: '',
        bairro: ''
    };

    window.irParapasso = function(numero) {

    }

    function validarPasso(numero){
        const erros = [];

        if(numero ===1) {
            if(!campoNome || !campoNome.value.trim()) {
                if (campoNome) erros.push('nome');
                mostrarErro('erro-nome', 'Nome Completo e Obrigatorio');
            }

            if(!campoEmail || campoEmail.value.trim()){
                if(campoEmail) erros.push('email');
                mostrarErro('erro-email', 'E-mail e obrigatorio');
            }else if (campoEmail && !validarEmail(campoEmail.value)) {
                erros.push('email');
                mostrarErro('erro-email', 'Email invalido');
            }

            if (!campoContacto || !campoContacto.value.trim()) {
                if (campoContacto) erros.push('contacto');
                mostrarErro('erro-contacto', 'Número de contacto é obrigatório');
            }
      
            if (!campoSenha || !campoSenha.value) {
                if (campoSenha) erros.push('senha');
                mostrarErro('erro-senha', 'Senha é obrigatória');
            } else if (campoSenha && campoSenha.value.length < 8) {
                erros.push('senha');
                mostrarErro('erro-senha', 'Mínimo 8 caracteres');
            }
            
            if (campoSenha && campoConfirmarSenha && campoSenha.value !== campoConfirmarSenha.value) {
                erros.push('confirmar');
                mostrarErro('erro-confirmar', 'Senhas não correspondem');
            }
        }
            
         return erros.length === 0;
    }

    function atualizarTela(){
        passos.forEach(passp => passoActual.classList.remove('active'));

        const passoActual_el = document.getElementById(`passo-${passoActual}`);
        if (passoActual_el) {
            passoActual_el.classList.add('active');
        }

        indicadores.forEach((ind, idx) => {
            if(idx +1 <= passoActual) {
                ind.classList.add('active');
            } else {
                ind.classList.remove('active');
            }
        });

        if (passoActual === 3) {
            actualizarResumo();
        }
    }

    

    function guardarDados() {
    if (campoNome) dados.nome = campoNome.value;
    if (campoEmail) dados.email = campoEmail.value;
    if (campoContacto) dados.contacto = campoContacto.value;
    if (campoSenha) dados.senha = campoSenha.value;
    if (campoDescricao) dados.descricao = campoDescricao.value;
    
    // Pegar ID da cultura selecionada
    if (campoCulturaID) dados.cultura_id = campoCulturaID.value;
    
    // Pegar texto da cultura
    const culturaDiv = document.querySelector('.cultura-item.active');
    if (culturaDiv) {
      dados.cultura = culturaDiv.querySelector('.cultura-nome').textContent;
    }
    
    if (campoProvincia) dados.provincia = campoProvincia.value;
    if (campoDistrito) dados.distrito = campoDistrito.value;
    if (campoBairro) dados.bairro = campoBairro.value;
  }
  
  // Atualizar resumo
  function atualizarResumo() {
    if (resumoNome) resumoNome.textContent = dados.nome || '—';
    if (resumoEmail) resumoEmail.textContent = dados.email || '—';
    if (resumoCultura) resumoCultura.textContent = dados.cultura || '—';
    
    let local = '';
    if (dados.provincia) {
      const opt = campoProvincia ? campoProvincia.options[campoProvincia.selectedIndex] : null;
      if (opt) local = opt.text;
    }
    if (dados.distrito) {
      const opt = campoDistrito ? campoDistrito.options[campoDistrito.selectedIndex] : null;
      if (opt) local += local ? ', ' + opt.text : opt.text;
    }
    if (dados.bairro) local += local ? ', ' + dados.bairro : dados.bairro;
    
    if (resumoLocal) resumoLocal.textContent = local || '—';
  }
  
  // Validar email
  function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
  }
  
  // Mostrar erro
  function mostrarErro(elementoId, mensagem) {
    const elemento = document.getElementById(elementoId);
    if (elemento) {
      elemento.textContent = mensagem;
    }
  }
  
  // Limpar erro
  function limparErro(elementoId) {
    const elemento = document.getElementById(elementoId);
    if (elemento) {
      elemento.textContent = '';
    }
  }
  
  // Listeners de teclado
  if (campoNome) {
    campoNome.addEventListener('input', function() {
      limparErro('erro-nome');
    });
  }
  
  if (campoEmail) {
    campoEmail.addEventListener('input', function() {
      limparErro('erro-email');
    });
  }
  
  if (campoSenha) {
    campoSenha.addEventListener('input', function() {
      atualizarForcaSenha();
      limparErro('erro-senha');
    });
  }
  
  if (campoConfirmarSenha) {
    campoConfirmarSenha.addEventListener('input', function() {
      limparErro('erro-confirmar');
    });
  }
  
  // Atualizar força da senha
  function atualizarForcaSenha() {
    if (!campoSenha) return;
    
    const senha = campoSenha.value;
    let forca = 'Fraca';
    let cor = '#e74c3c';
    
    if (senha.length >= 8) {
      if (/[A-Z]/.test(senha) && /[0-9]/.test(senha) && /[!@#$%^&*]/.test(senha)) {
        forca = 'Forte';
        cor = '#27ae60';
      } else if (/[A-Z]/.test(senha) && /[0-9]/.test(senha)) {
        forca = 'Média';
        cor = '#f39c12';
      }
    }
    
    const forcaElement = document.getElementById('forca-txt');
    if (forcaElement) {
      forcaElement.textContent = forca;
      forcaElement.style.color = cor;
    }
  }
  
  // Enviar formulário
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      if (!validarPasso(3)) {
        mostrarToast('Preencha todos os campos obrigatórios', 'erro');
        return;
      }
      
      if (!campoTermos || !campoTermos.checked) {
        mostrarErro('erro-termos', 'Deve aceitar os termos de uso');
        mostrarToast('Deve aceitar os termos de uso', 'erro');
        return;
      }
      
      // Guardar dados finais
      guardarDados();
      
      // Simular envio
      submeterFormulario();
    });
  }
  
  // Submeter formulário
  function submeterFormulario() {
    // Ocultar formulário
    const formEl = document.getElementById('formCadastro');
    if (formEl) formEl.style.display = 'none';
    
    // Mostrar estado de sucesso
    const sucessoEstado = document.getElementById('sucessoEstado');
    if (sucessoEstado) {
      sucessoEstado.style.display = 'block';
      
      // Preencher nome no sucesso
      const sucessoNome = document.getElementById('sucesso-nome');
      if (sucessoNome) {
        sucessoNome.textContent = dados.nome;
      }
      
      // Gerar ID
      const sucessoId = document.getElementById('sucesso-id');
      if (sucessoId) {
        const id = 'GM-' + Math.random().toString().substr(2, 4).padStart(4, '0');
        sucessoId.textContent = 'ID #' + id;
      }
    }
    
    mostrarToast('Conta criada com sucesso!', 'sucesso');
  }
  
  // Mostrar toast
  function mostrarToast(mensagem, tipo = 'info') {
    if (!toastMsg) return;
    toastMsg.textContent = mensagem;
    toast.className = 'toast ' + tipo;
    toast.style.display = 'block';
    
    setTimeout(() => {
      toast.style.display = 'none';
    }, 3000);
  }
  
  // Inicializar
  atualizarTela();
  
  // Função para selecionar cultura
  window.selCultura = function(id, nome) {
    // Remover classe active de todas as culturas
    document.querySelectorAll('.cultura-item').forEach(item => {
      item.classList.remove('active');
    });
    
    // Adicionar classe active ao elemento clicado
    const elem = document.querySelector(`.cultura-item[data-id="${id}"]`) ||
                 event.target.closest('.cultura-item');
    if (elem) {
      elem.classList.add('active');
    }
    
    // Guardar ID da cultura
    const campoCulturaID = document.getElementById('cultura_principal');
    if (campoCulturaID) {
      campoCulturaID.value = id;
    }
    
    // Guardar no objeto dados
    dados.cultura = nome;
    dados.cultura_id = id;
  }
  
  // Função para carregar distritos
  window.carregarDistritos = function() {
    // Simular carregamento de distritos baseado na província
    const provincia = document.getElementById('provincia');
    const distrito = document.getElementById('distrito');
    
    if (!provincia || !distrito) return;
    
    const distritos = {
      '1': [
        { id: '101', nome: 'Kamubukubu' },
        { id: '102', nome: 'Kamavota' },
        { id: '103', nome: 'Nhlamankulu' }
      ],
      '2': [
        { id: '201', nome: 'Magude' },
        { id: '202', nome: 'Chókwè' },
        { id: '203', nome: 'Chigubo' }
      ],
      '3': [
        { id: '301', nome: 'Xai-Xai' },
        { id: '302', nome: 'Chokoe' },
        { id: '303', nome: 'Mabote' }
      ]
    };
    
    const provinciaValue = provincia.value;
    const distritosData = distritos[provinciaValue] || [];
    
    // Limpar opções atuais
    distrito.innerHTML = '<option value="">Seleccione o distrito</option>';
    
    // Adicionar novas opções
    distritosData.forEach(d => {
      const option = document.createElement('option');
      option.value = d.id;
      option.textContent = d.nome;
      distrito.appendChild(option);
    });
    
    // Habilitar/Desabilitar distrito
    distrito.disabled = !provinciaValue;
  }
});