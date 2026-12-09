<h1>Resultado de la compra</h1>
<hr/>

{{if paymentCompleted}}

    <h2>¡Pago completado!</h2>
    <p>PayPal confirmó correctamente el pago.</p>

    {{if transactionSaved}}
        <p>La transacción fue registrada en el historial.</p>
    {{endif transactionSaved}}

    {{ifnot transactionSaved}}
        <p>El pago fue confirmado, pero no se pudo registrar la transacción.</p>
    {{endifnot transactionSaved}}

    <a href="index.php?page=Transacciones_Historial">
        Consultar historial de transacciones
    </a>

{{endif paymentCompleted}}

{{ifnot paymentCompleted}}
    <h2>No se pudo confirmar el pago.</h2>
    <p>Verifique el estado de la orden en PayPal.</p>
{{endifnot paymentCompleted}}

<hr/>

<h3>Información de PayPal</h3>
<pre>{{orderjson}}</pre>