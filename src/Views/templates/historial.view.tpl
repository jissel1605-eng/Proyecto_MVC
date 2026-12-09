<section class="depth-1 px-4 py-4">
    <h1>Historial de Transacciones</h1>

    {{if esAdministrador}}
        <h2>Resumen de compras por cliente</h2>

        {{if hayUsuarios}}
            <section class="WWList">
                <table>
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
                                <td>L {{totalComprado}}</td>
                            </tr>
                        {{endfor resumenUsuarios}}
                    </tbody>
                </table>
            </section>
        {{endif hayUsuarios}}

        <hr/>
        <h2>Todas las transacciones</h2>
    {{endif esAdministrador}}

    {{ifnot esAdministrador}}
        <h2>Mis compras</h2>
    {{endifnot esAdministrador}}

    {{if hayTransacciones}}
        <section class="WWList">
            <table>
                <thead>
                    <tr>
                        {{if esAdministrador}}
                            <th>Cliente</th>
                            <th>Correo</th>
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
                            {{if &esAdministrador}}
                                <td>{{username}}</td>
                                <td>{{useremail}}</td>
                            {{endif &esAdministrador}}
                            <td>{{transactionDate}}</td>
                            <td>{{transactionReference}}</td>
                            <td>L {{transactionTotal}}</td>
                            <td>{{transactionCurrency}}</td>
                            <td>{{transactionStatus}}</td>
                            <td>{{paymentMethod}}</td>
                        </tr>
                    {{endfor transacciones}}
                </tbody>
            </table>
        </section>
    {{endif hayTransacciones}}

    {{ifnot hayTransacciones}}
        <p>No hay transacciones registradas todavía.</p>
    {{endifnot hayTransacciones}}
</section>
