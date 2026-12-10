<section class="depth-1 px-4 py-4 resultado-pago">
    <h1>Resultado de la compra</h1>

    {{if paymentCompleted}}
        <div class="resultado-ok">
            <h2>¡Pago completado!</h2>
            <p>PayPal confirmó el pago.</p>
        </div>
        {{if transactionSaved}}
            <p>La compra se guardó en el historial.</p>
        {{endif transactionSaved}}
        {{ifnot transactionSaved}}
            <p class="error">El pago se hizo, pero no se pudo guardar la compra.</p>
        {{endifnot transactionSaved}}
        <a href="index.php?page=Transacciones_Historial" class="link">Ver historial de compras</a>
    {{endif paymentCompleted}}

    {{ifnot paymentCompleted}}
        <div class="resultado-error">
            <h2>No se pudo confirmar el pago</h2>
            <p>Revise el estado de la orden en PayPal.</p>
        </div>
        <a href="index.php?page=Checkout_Carretilla" class="link">Volver a la carretilla</a>
    {{endifnot paymentCompleted}}
</section>
