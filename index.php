<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🦗 PIX Gafanhoto</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, sans-serif; }
        body { background: ##9edaef; padding: 20px; color: #166534; }
        .container { max-width: 400px; margin: 0 auto; background: #9edaef; padding: 20px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 20px; }
        .logo { width:130px; margin-bottom: 10px; }
        h1 { font-size: 1.5rem; margin-bottom: 5px; }
        .subtitle { color: #64748b; font-size: 0.9rem; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; border: 2px solid #bbf7d0; border-radius: 8px; font-size: 16px; }
        input:focus { outline: none; border-color: #32bcad; }
        .btn { width: 100%; padding: 14px; background: #32bcad; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn:disabled { opacity: 0.6; cursor: wait; }
        .result { display: none; margin-top: 20px; padding-top: 20px; border-top: 2px solid #f1f5f9; }
        .result.active { display: block; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .result-header { text-align: center; margin-bottom: 15px; }
        .result-header h2 { color: #16a34a; font-size: 1.3rem; }
        .badge { display: inline-block; background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; margin-top: 5px; }
        .qr-box { text-align: center; margin: 15px 0; padding: 10px; background: white; border-radius: 8px; }
        #qrcode { display: inline-block; padding: 10px; background: white; border: 4px solid #32bcad; border-radius: 12px; }
        #qrcode img { display: block; }
        .qr-box p { font-size: 0.8rem; color: #64748b; margin-top: 10px; }
        .pix-code { background: #f8fafc; padding: 12px; border-radius: 8px; font-family: monospace; font-size: 10px; word-break: break-all; margin: 10px 0; border: 1px solid #e2e8f0; max-height: 100px; overflow-y: auto; }
        .btn-copy { background: #16a34a; }
        .btn-download { background: #64748b; }
        .info { background: #f0fdf4; padding: 12px; border-radius: 8px; font-size: 0.85rem; margin-top: 15px; border-left: 4px solid #32bcad; }
        .footer { text-align: center; margin-top: 20px; font-size: 0.75rem; color: #64748b; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="assets/img/gerador_pix.png" alt="🦗" class="logo" onerror="this.style.display='none'">
        <h1>💚 Gafanhoto do PIX</h1>
        <p class="subtitle">Gere CPF válido + QR Code PIX, <strong> e doe  para  uma pessoa  aleatoria</strong>  e lembre se a fe sem obras  e  fe morta!</p>
    </div>

    <form id="pixForm">
        <div class="form-group">
            <label for="valor">💰 Valor (R$)</label>
            <input type="text" id="valor" name="valor" placeholder="Ex: 10 ou 10,50" inputmode="decimal" required>
        </div>
        <div class="form-group">
            <label for="nome">🏪 Nome do Recebedor</label>
            <input type="text" id="nome" name="nome" value="Pequeno Gafanhoto do Pix" maxlength="25">
        </div>
        <div class="form-group">
            <label for="cidade">📍 Cidade</label>
            <input type="text" id="cidade" name="cidade" value="BRASIL" maxlength="15">
        </div>
        <button type="submit" class="btn" id="btnGerar">🦗 Gerar PIX</button>
    </form>

    <div class="result" id="resultado">
        <div class="result-header">
            <h2>✅ PIX Gerado!</h2>
            <div class="badge" id="badgeCPF">CPF: ---</div>
        </div>
        
        <div class="qr-box">
            <div id="qrcode"></div>
            <p>📱 Escaneie com app do banco</p>
        </div>

        <div>
            <label style="font-weight:bold; font-size:0.85rem;">📋 PIX Copia e Cola:</label>
            <div class="pix-code" id="pixCode">---</div>
            <button class="btn btn-copy" onclick="copiarPix()">📋 Copiar Código</button>
            <button class="btn btn-download" onclick="baixarQR()">📥 Baixar QR Code</button>
        </div>

        <div class="info">
            <strong>ℹ️ Como usar:</strong><br>
            1️⃣ Escaneie o QR Code OU copie o código<br>
            2️⃣ No banco: PIX › Pagar<br>
            3️⃣ Confirme o valor: <strong id="confValor">R$ --</strong><br>
            4️⃣ Pronto! 🎉
        </div>
    </div>
</div>

<div class="footer">
    <p>🔐 Offline • Dados não saem do dispositivo</p>
</div>

<script>
let qrCodeObj = null;

// Copiar PIX
async function copiarPix() {
    const code = document.getElementById('pixCode').textContent;
    try {
        await navigator.clipboard.writeText(code);
        alert('✅ Copiado!');
    } catch {
        const ta = document.createElement('textarea');
        ta.value = code;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        alert('✅ Copiado!');
    }
}

// Baixar QR Code
function baixarQR() {
    const qrDiv = document.getElementById('qrcode');
    const img = qrDiv.querySelector('img');
    if (img) {
        const link = document.createElement('a');
        link.download = 'pix_qr_' + Date.now() + '.png';
        link.href = img.src;
        link.click();
        alert('📥 QR Code baixado!');
    }
}

// Limpar QR Code anterior
function limparQR() {
    const qrDiv = document.getElementById('qrcode');
    qrDiv.innerHTML = '';
    if (qrCodeObj) {
        qrCodeObj = null;
    }
}

// Submit do formulário
document.getElementById('pixForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('btnGerar');
    const result = document.getElementById('resultado');
    const originalText = btn.textContent;
    
    btn.disabled = true;
    btn.textContent = '⏳ Gerando...';
    result.classList.remove('active');
    
    // Limpa QR anterior
    limparQR();

    try {
        const formData = new FormData(this);
        const res = await fetch('pix.php', { method: 'POST', body: formData });
        
        // Verifica se é JSON
        const contentType = res.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('Servidor retornou HTML em vez de JSON. Verifique se o pix.php existe.');
        }
        
        const data = await res.json();

        if (data.erro) {
            alert('❌ ' + data.erro);
            return;
        }

        // Preenche dados
        document.getElementById('badgeCPF').textContent = 'CPF: ' + data.cpf_formatado;
        document.getElementById('confValor').textContent = 'R$ ' + data.valor;
        document.getElementById('pixCode').textContent = data.pix_copia_cola;
        
        // ✅ GERA QR CODE USANDO JAVASCRIPT (LOCAL - SEM API)
        setTimeout(() => {
            qrCodeObj = new QRCode(document.getElementById('qrcode'), {
                text: data.pix_copia_cola,
                width: 250,
                height: 250,
                correctLevel: QRCode.CorrectLevel.M
            });
        }, 100);
        
        result.classList.add('active');
        result.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

    } catch (err) {
        console.error('Erro:', err);
        alert('❌ Erro: ' + err.message + '\n\nVerifique se o arquivo pix.php está na mesma pasta.');
    } finally {
        btn.disabled = false;
        btn.textContent = originalText;
    }
});
</script>
</body>
</html>