<section class="depth-1 px-4 py-4">
  <h1>Gestión de Productos</h1>
  <form method="get" action="index.php" class="grid flex align-center">
    <input type="hidden" name="page" value="Productos_Productos" />
    <div class="col-12 col-m-6">
      <input
        class="width-full"
        type="text"
        name="search"
        value="{{search}}"
        placeholder="Buscar por nombre o descripción"
      />
    </div>
    <div class="col-12 col-m-6 flex">
      <button type="submit" class="primary">Buscar</button>
      &nbsp;<a
        class="link"
        href="index.php?page=Productos_Producto&mode=INS"
      >Nuevo producto</a>
    </div>
  </form>
  <p>{{total}} producto(s) encontrados.</p>
  <section class="WWList">
    <table>
      <thead>
        <tr>
          <th>Código</th>
          <th>Nombre</th>
          <th>Categoría</th>
          <th>Precio (L)</th>
          <th>Stock</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        {{foreach productos}}
        <tr>
          <td>{{productId}}</td>
          <td>{{productName}}</td>
          <td>{{categoryName}}</td>
          <td>{{productPrice}}</td>
          <td>{{productStock}}</td>
          <td>{{statusText}}</td>
          <td>
            <a
              class="link"
              href="index.php?page=Productos_Producto&mode=DSP&id={{productId}}"
            >Ver</a>
            |
            <a
              class="link"
              href="index.php?page=Productos_Producto&mode=UPD&id={{productId}}"
            >Editar</a>
            |
            <a
              class="link"
              href="index.php?page=Productos_Producto&mode=DEL&id={{productId}}"
            >Eliminar</a>
          </td>
        </tr>
        {{endfor productos}}
      </tbody>
    </table>
  </section>
  {{pagination}}
</section>