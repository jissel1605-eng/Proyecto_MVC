<style>
    .checkout-result-wrapper {
        max-width: 780px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    .result-card {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .result-banner {
        padding: 1.75rem 1.5rem;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
    }
    .result-banner--success {
        background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
    }
    .result-banner--warning {
        background: linear-gradient(180deg, #fef2f2 0%, #ffffff 100%);
    }
    .status-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }
    .status-icon--success {
        background-color: #d1fae5;
        color: #047857;
    }
    .status-icon--warning {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .result-body {
        padding: 1.5rem;
    }
    .json-box {
        background-color: #0f172a;
        color: #e2e8f0;
        border-radius: 10px;
        padding: 1rem 1.25rem;
        font-size: 0.85rem;
        line-height: 1.5;
        max-height: 360px;
        overflow: auto;
        margin-bottom: 0;
    }
</style>

<div class="checkout-result-wrapper">
    <div class="mb-3">
        <h1 class="h3 fw-bold mb-1">Resultado de la compra</h1>
        <p class="text-muted small mb-0">Estado de confirmación y detalle técnico devuelto por PayPal.</p>
    </div>

    <div class="result-card">
        {{if paymentCompleted}}
            <div class="result-banner result-banner--success">
                <div class="status-icon status-icon--success" aria-hidden="true">✓</div>
                <h2 class="h4 fw-bold text-success mb-1">¡Pago completado!</h2>
                <p class="text-secondary mb-0">PayPal confirmó correctamente el pago.</p>
            </div>

            <div class="result-body">
                {{if transactionSaved}}
                    <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                        <div>La transacción fue registrada en el historial.</div>
                    </div>
                {{endif transactionSaved}}

                {{ifnot transactionSaved}}
                    <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
                        <div>El pago fue confirmado, pero no se pudo registrar la transacción.</div>
                    </div>
                {{endifnot transactionSaved}}

                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <span class="text-muted small">Puedes revisar el movimiento en cualquier momento.</span>
                    <a href="index.php?page=Transacciones_Historial" class="btn btn-primary px-4">
                        Consultar historial de transacciones
                    </a>
                </div>
            </div>
        {{endif paymentCompleted}}

        {{ifnot paymentCompleted}}
            <div class="result-banner result-banner--warning">
                <div class="status-icon status-icon--warning" aria-hidden="true">!</div>
                <h2 class="h4 fw-bold text-danger mb-1">No se pudo confirmar el pago.</h2>
                <p class="text-secondary mb-0">Verifique el estado de la orden en PayPal.</p>
            </div>
        {{endifnot paymentCompleted}}
    </div>

    
</div>