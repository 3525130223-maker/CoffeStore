<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        background: linear-gradient(135deg, #1f0e11 0%, #2a1418 50%, #15090b 100%);
        font-family: 'Poppins', sans-serif;
        color: #ffffff;
        margin: 0;
        padding: 30px 20px;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        box-sizing: border-box;
    }

    .error-card {
        background-color: #271215;
        width: 100%;
        max-width: 520px;
        padding: 40px 35px;
        border-radius: 20px;
        border: 1px solid rgba(255, 82, 82, 0.25);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.65),
                    0 0 25px rgba(255, 82, 82, 0.1);
        text-align: center;
        box-sizing: border-box;
    }

    .error-title {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin: 0 0 18px 0;
        font-size: 24px;
        font-weight: 700;
        color: #ff5c5c;
    }

    .error-title img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }

    .error-message-box {
        background-color: #1a0b0d;
        border: 1px solid #3d2125;
        border-left: 4px solid #ff5c5c;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 28px;
    }

    .error-message-box p {
        margin: 0;
        font-size: 15px;
        font-weight: 400;
        color: #e0d0d0;
        line-height: 1.5;
        word-break: break-word;
    }

    .btn-volver {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 32px;
        background-color: #ff9f00;
        border: none;
        border-radius: 30px;
        color: #1f0e11;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(255, 159, 0, 0.35);
        transition: all 0.3s ease;
    }

    .btn-volver:hover {
        background-color: #e68f00;
        box-shadow: 0 6px 20px rgba(255, 159, 0, 0.55);
        transform: translateY(-2px);
    }

    .btn-volver:active {
        transform: translateY(0);
    }
</style>

<div class="error-card">
    <h1 class="error-title">
        <img src="../assets/img/error.png" alt="Error"> Ocurrió un error
    </h1>

    <div class="error-message-box">
        <p>
            <?php 
                if (!empty($mensajeError)) {
                    echo htmlspecialchars($mensajeError);
                } else {
                    echo "Ha ocurrido un error inesperado. Intenta nuevamente.";
                }
            ?>
        </p>
    </div>

    <input type="button" class="btn-volver" value="Volver" onclick="history.back()">
</div>