# 🦗 PIX Gafanhoto - Gerador de PIX Solidário

> Gere CPFs válidos e QR Codes PIX instantâneos para doações ou testes.

## 💚 O Conceito

O **PIX Gafanhoto** é um projeto open-source que permite gerar payloads PIX utilizando **CPFs matematicamente válidos**. 

O algoritmo calcula os dígitos verificadores do CPF em tempo real, garantindo que o código gerado passe na validação dos sistemas bancários, embora o número não pertença a uma pessoa física específica.

### 🕊️ A Missão
A ideia é simples: gerar um pagamento de valor baixo (ex: R$ 1,00) para um CPF válido que não existe no cadastro de ninguém. 
1. O sistema gera um CPF válido aleatoriamente.
2. Você paga o boleto/PIX.
3. Se o pagamento for aceito pelo banco, **abençoe um desconhecido**. 🙏

---

## 🛠️ Tecnologias

*   **PHP 7+**: Processamento lógico (Cálculo de CRC16, Dígitos Verificadores do CPF).
*   **JavaScript**: Renderização do QR Code no front-end.
*   **HTML/CSS**: Interface responsiva e leve.

## 🚀 Como Rodar

Este projeto roda diretamente no seu navegador sem necessidade de banco de dados.

1.  **Faça o download** dos arquivos ou clone o repositório.
2.  Abra o terminal na pasta do projeto e inicie o servidor PHP embutido:
    ```bash
    php -S localhost:8000
    ```
3.  Acesse no navegador: [http://localhost:8000](http://localhost:8000)

## 📂 Estrutura do Projeto

| Arquivo | Descrição |
| :--- | :--- |
| `index.php` | Interface do usuário e integração com a API de QR Code. |
| `pix.php` | Backend que gera o CPF e monta o Payload PIX (EMVCo). |
| `gera_cpf.php` | Script auxiliar para validação e geração de CPFs em lote. |

## ⚙️ Funcionalidades

*   ✅ Geração de CPF válido (com dígitos verificadores corretos).
*   ✅ Cálculo automático de CRC16 para o payload PIX.
*   ✅ Geração de **QR Code** e **PIX Copia e Cola**.
*   ✅ Aceita valores com vírgula ou ponto.
*   ✅ Interface 100% responsiva.

## ⚠️ Aviso Legal e Ético

> **IMPORTANTE**: Os CPFs gerados por este sistema são **matematicamente válidos** (passam no algoritmo de validação), mas **NÃO estão vinculados a pessoas reais**.
> 
> *   Este projeto foi criado para fins de **estudo de programação** e **doações anônimas**.
> *   O uso deste código para fraudes, falsidade ideológica ou obtenção de vantagens indevidas é **crime** conforme a legislação brasileira.
> *   Use com responsabilidade.

---

**Feito com 💚 para a comunidade Open Source.**
