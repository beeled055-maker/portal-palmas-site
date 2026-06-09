<footer id="asymmetric-red-footer">
    <!-- Área do Footer Hero -->
    <div class="split-footer-container">
        <div class="footer-hero-side">
            <div class="brand-typography">
                <h2><img src="images/LOg.png" alt="Portal+p" class="logo-img"></h2>
                <p class="city-tag">Palmas & Região</p>
            </div>
            <p class="hero-manifesto">A verdade impressa no pixel.</p>
            <div class="social-minimal-row">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a>
                <a href="https://www.youtube.com/@ifprpalmas"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Barra Inferior -->
    <div class="asymmetric-bottom-bar">
        <div class="container-bottom">
            <p>&copy; 2026 <strong>Portal+p</strong>. Criado por Carolini Bueno e Andre Luiz Bolico.</p>
            <div class="bottom-policies">
                <a href="#" onclick="openModal('modal-termos')">Termos de Uso</a>
            </div>
        </div>
    </div>

    <!-- Modal Premium -->
    <div id="modal-termos" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal('modal-termos')">&times;</span>
            <header class="modal-header">
                <h2>Termos e Condições de Uso</h2>
                <p class="last-update">Última atualização: 8 de junho de 2026</p>
            </header>

            <div class="modal-body">
                <p>Bem-vindo ao <strong>Portal+p</strong>. Ao acessar este site, você concorda com as diretrizes abaixo,
                    estabelecidas para garantir uma experiência segura e ética para nossos leitores.</p>

                <h3>1. Propriedade Intelectual</h3>
                <p>Todo o conteúdo, logotipos e elementos gráficos são propriedade exclusiva do
                    <strong>Portal+p</strong>. A reprodução total ou parcial, sem autorização, é estritamente proibida.
                </p>

                <h3>2. Conduta do Usuário</h3>
                <p>É vedada a utilização do portal para fins ilícitos, disseminação de conteúdo ofensivo, spam ou
                    qualquer tentativa de comprometer a integridade técnica da plataforma.</p>

                <h3>3. Limitação de Responsabilidade</h3>
                <p>Empenhamo-nos em manter informações precisas, porém não garantimos a ausência de erros ou
                    interrupções. O uso das informações é de responsabilidade exclusiva do usuário.</p>

                <h3>4. Links de Terceiros</h3>
                <p>O Portal+p pode conter links para sites externos. Não nos responsabilizamos pelas políticas ou
                    conteúdos de sites de terceiros.</p>

                <h3>5. Disposições Gerais</h3>
                <p>Reservamo-nos o direito de atualizar estes Termos a qualquer momento. A continuidade do uso do site
                    após alterações implica a aceitação tácita dos novos termos.</p>
            </div>
        </div>
    </div>

    <style>
        /* Estilização Geral */
        #asymmetric-red-footer {
            background-color: #b31d1d;
            padding: 40px 0 0 0;
            color: #ffffff;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .split-footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px 20px 24px;
        }

        .logo-img {
            width: 110px;
            margin-bottom: 5px;
        }

        .city-tag {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: #ffcbd1;
            font-weight: 700;
            margin: 0 0 10px 0;
        }

        .hero-manifesto {
            font-size: 0.9rem;
            line-height: 1.4;
            color: #f3f4f6;
            margin-bottom: 20px;
            max-width: 300px;
        }

        .social-minimal-row {
            display: flex;
            gap: 20px;
        }

        .social-minimal-row a i {
            color: #ffffff;
            font-size: 1.2rem;
            transition: opacity 0.3s;
        }

        .social-minimal-row a:hover {
            opacity: 0.7;
        }

        /* Rodapé Fundo */
        .asymmetric-bottom-bar {
            background-color: #7a0c0c;
            padding: 20px 0;
            margin-top: 20px;
        }

        .container-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #ffcbd1;
        }

        .bottom-policies a {
            color: #ffcbd1;
            text-decoration: underline;
            cursor: pointer;
        }

        /* Modal Premium Design */
        .modal-overlay {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: #fff;
            color: #333;
            margin: 5vh auto;
            padding: 50px;
            width: 90%;
            max-width: 700px;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }

        .close-btn {
            position: absolute;
            right: 30px;
            top: 20px;
            font-size: 30px;
            cursor: pointer;
            color: #888;
        }

        .close-btn:hover {
            color: #a82020;
        }

        .modal-header h2 {
            color: #a82020;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .last-update {
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 30px;
        }

        .modal-body h3 {
            font-size: 1.1rem;
            color: #222;
            margin: 25px 0 10px 0;
            border-left: 4px solid #a82020;
            padding-left: 12px;
        }

        .modal-body p {
            line-height: 1.7;
            color: #555;
            margin-bottom: 15px;
        }
    </style>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = "block";
            document.body.style.overflow = "hidden";
        }

        function closeModal(id) {
            document.getElementById(id).style.display = "none";
            document.body.style.overflow = "auto";
        }
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                closeModal(event.target.id);
            }
        }
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay').forEach(m => closeModal(m.id));
            }
        });
    </script>
</footer>
