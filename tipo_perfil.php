<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deportia</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Lato", sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .titulo-principal {
            color: #1e3a8a;
            font-size: 36px;
            margin-bottom: 10px;
            text-align: center;
            font-weight: 700;
        }
        
        .subtitulo {
            color: #374151;
            font-size: 20px;
            margin-bottom: 50px;
            text-align: center;
            font-weight: 400;
        }
        
        .contenedor-perfiles {
            background-color: #ffffff;
            padding: 50px 40px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            border-top: 6px solid #f4c430;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        .separador {
            display: block;
            width: 60px;
            height: 3px;
            background-color: #f4c430;
            margin: 0 auto 40px;
            border-radius: 2px;
        }
        
        .opcion-perfil {
            margin-bottom: 25px;
            width: 100%;
        }
        
        .btn-perfil {
            width: 100%;
            background-color: #f4c430;
            color: #1e3a8a;
            border: none;
            padding: 16px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: "Lato", sans-serif;
            text-align: left;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .btn-perfil:hover {
            background-color: #e6b625;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .btn-perfil:active {
            transform: translateY(0);
        }
        
        .icono-perfil {
            width: 30px;
            height: 30px;
            margin-right: 15px;
        }
        
        .texto-boton {
            flex-grow: 1;
            text-align: center;
        }
        
        .flecha {
            color: #1e3a8a;
            font-size: 18px;
            font-weight: bold;
        }
        
        .logo-container {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .logo-container img {
            max-height: 70px;
            width: auto;
        }
        
        @media (max-width: 768px) {
            .titulo-principal {
                font-size: 28px;
            }
            
            .subtitulo {
                font-size: 18px;
                margin-bottom: 30px;
            }
            
            .contenedor-perfiles {
                padding: 40px 30px;
            }
            
            .btn-perfil {
                padding: 14px 18px;
                font-size: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .titulo-principal {
                font-size: 24px;
            }
            
            .subtitulo {
                font-size: 16px;
                margin-bottom: 25px;
            }
            
            .contenedor-perfiles {
                padding: 30px 20px;
            }
            
            .btn-perfil {
                padding: 12px 16px;
                font-size: 14px;
            }
            
            .icono-perfil {
                width: 25px;
                height: 25px;
                margin-right: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="logo-container">
        <img src="Imagenes/Menú/logo.png" alt="Logo Soccer Agency">
    </div>
    
    <h1 class="titulo-principal">¡Bienvenido Deportia!</h1>
    <h2 class="subtitulo">Selecciona un perfil para continuar</h2>
    
    <div class="contenedor-perfiles">
        <div class="separador"></div>
        
        <div class="opcion-perfil">
            <a href="Entrenadores/Registro.php">
                <button class="btn-perfil">
                    <span class="texto-boton">Ingresar como entrenador</span>
                    <span class="flecha">→</span>
                </button>
            </a>
        </div>
        
        <div class="opcion-perfil">
            <a href="admin/Registro.html">
                <button class="btn-perfil">
                    <span class="texto-boton">Ingresar como moderador</span>
                    <span class="flecha">→</span>
                </button>
            </a>
        </div>
    </div>

    <script>
        // Asegurarse de que los enlaces funcionen correctamente con los botones
        document.querySelectorAll('.btn-perfil').forEach(button => {
            button.addEventListener('click', function() {
                const link = this.parentElement;
                if (link.tagName === 'A' && link.href) {
                    window.location.href = link.href;
                }
            });
        });
        
        // Agregar efecto visual al pasar el ratón sobre los botones
        document.querySelectorAll('.btn-perfil').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>