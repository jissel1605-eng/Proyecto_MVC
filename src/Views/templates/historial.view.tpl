<h1>Historial de Transacciones</h1>
<hr/>

{{if esAdministrador}}

    <h2>Resumen de compras por cliente</h2>

    {{if hayUsuarios}}
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Correo</th>
                        <th>Total de compras</th>
                        <th>Total comprado</th>
                    </tr>
                </thead>
                <tbody>
                    {{foreach resumenUsuarios}}
                        <tr>
                            <td>{{username}}</td>
                            <td>{{useremail}}</td>
                            <td>{{totalTransacciones}}</td>
                            <td>$ {{totalComprado}}</td>
                        </tr>
                    {{endfor resumenUsuarios}}
                </tbody>
            </table>
        </div>
    {{endif hayUsuarios}}

    <hr/>
    <h2>Todas las transacciones</h2>

{{endif esAdministrador}}

{{ifnot esAdministrador}}
    <h2>Mis compras</h2>
{{endifnot esAdministrador}}

{{if hayTransacciones}}

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    {{if esAdministrador}}
                        <th>Cliente</th>
                    {{endif esAdministrador}}
                    <th>Fecha</th>
                    <th>Referencia</th>
                    <th>Total</th>
                    <th>Moneda</th>
                    <th>Estado</th>
                    <th>Método de pago</th>
                </tr>
            </thead>
            <tbody>
                {{foreach transacciones}}
                    <tr>
                        {{if esAdministrador}}
                            <td>{{username}}</td>
                        {{endif esAdministrador}}
                        <td>{{transactionDate}}</td>
                        <td>{{transactionReference}}</td>
                        <td>$ {{transactionTotal}}</td>
                        <td>{{transactionCurrency}}</td>
                        <td>{{transactionStatus}}</td>
                        <td>PayPal</td>
                    </tr>
                {{endfor transacciones}}
            </tbody>
        </table>
    </div>

{{endif hayTransacciones}}

{{ifnot hayTransacciones}}
    <p>No hay transacciones registradas todavía.</p>
{{endifnot hayTransacciones}}