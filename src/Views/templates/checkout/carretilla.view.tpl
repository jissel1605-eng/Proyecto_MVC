<section class="carretilla-page depth-1 px-4 py-4">
    <h1>Carretilla de Compra</h1>

    <form method="post" action="index.php?page=Checkout_Carretilla">

        <input type="hidden" name="xsftoken" value="{{xsftoken}}" />

        <label>Producto:</label>

        <select name="productId" required>
            <option value="">Seleccione un producto</option>
            {{foreach productosDisponibles}}
            <option value="{{productId}}">
                {{productName}} - Disponibles: {{productStock}}
            </option>
            {{endfor productosDisponibles}}
        </select>

        <label>Cantidad:</label>

        <input type="number" name="cantidad"
            value="1" min="1" required />

        <button type="submit" name="accion"
            value="agregar" class="primary">
            Agregar a la carretilla
        </button>

    </form>

    {{ifnot hayProductos}}
    <p>No tiene productos en su carretilla.</p>
    {{endifnot hayProductos}}

    {{if hayProductos}}
    <section class="WWList">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio (L)</th>
                    <th>Cantidad y acciones</th>
                    <th>Subtotal (L)</th>
                </tr>
            </thead>
            <tbody>
                {{foreach productos}}
                <tr>
                    <td>{{productName}}</td>
                    <td>L {{crrprc}}</td>
                    <td>
                        <form method="post"
                            action="index.php?page=Checkout_Carretilla">

                            <input type="hidden" name="xsftoken"
                                value="{{xsftoken}}" />

                            <input type="hidden" name="productId"
                                value="{{productId}}" />

                            <input type="number" name="cantidad"
                                value="{{crrctd}}" min="1" required />

                            <button type="submit" name="accion"
                                value="actualizar" class="primary">
                                Actualizar
                            </button>

                            <button type="submit" name="accion"
                                value="eliminar" formnovalidate>
                                Eliminar
                            </button>
                        </form>
                    </td>
                    <td>L {{subtotal}}</td>
                </tr>
                {{endfor productos}}
            </tbody>
        </table>
    </section>

    <h2>Total de compra: L {{total}}</h2>
    {{endif hayProductos}}

    <div class="cart-actions">
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="Checkout_Catalogo" />
            <button type="submit">Seguir comprando</button>
        </form>

        {{if hayProductos}}
            {{if puedeComprar}}
            <form method="post" action="index.php?page=Checkout_Checkout">
                <input type="hidden" name="xsftoken" value="{{xsftoken}}" />
                <button class="primary" type="submit">Confirmar compra</button>
            </form>
            {{endif puedeComprar}}
            {{ifnot puedeComprar}}
            <p class="cart-checkout-note">Inicia sesión con una cuenta de cliente para confirmar la compra.</p>
            {{endifnot puedeComprar}}
        {{endif hayProductos}}
    </div>
</section>
