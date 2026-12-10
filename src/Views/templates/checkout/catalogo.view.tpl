<section class="container-l">
  <section class="grid align-center">
    <div class="col-12 col-m-8">
      <h1>Catálogo de productos</h1>
      <p>Encuentra tus productos naturales y agrégalos a tu carretilla.</p>
    </div>
    <div class="col-12 col-m-4 right">
      <a class="link" href="index.php?page=Checkout_Carretilla">Ver carretilla</a>
    </div>
  </section>

  <form class="grid align-end depth-1 py-3" method="get" action="index.php">
    <input type="hidden" name="page" value="Checkout_Catalogo" />
    <div class="col-12 col-m-5">
      <label for="txtSearch">Buscar productos</label>
      <input class="width-full" type="search" id="txtSearch" name="search" value="{{search}}" placeholder="Nombre o descripción" />
    </div>
    <div class="col-12 col-m-5">
      <label for="cmbCategoria">Categoría</label>
      <select class="width-full" id="cmbCategoria" name="categoryId">
        <option value="0">Todas las categorías</option>
        {{foreach categorias}}
        <option value="{{categoryId}}" {{selected}}>{{categoryName}}</option>
        {{endfor categorias}}
      </select>
    </div>
    <div class="col-12 col-m-2">
      <button class="primary width-full" type="submit">Buscar</button>
    </div>
  </form>

  {{ifnot hayProductos}}
  <p class="center">No se encontraron productos disponibles con esos filtros.</p>
  {{endifnot hayProductos}}

  {{if hayProductos}}
  <section class="grid">
    {{foreach productos}}
    <div class="col-12 col-m-6 col-l-3">
      <article class="producto depth-1">
        {{if productImgUrl}}
        <img src="{{productImgUrl}}" alt="{{productName}}" />
        {{endif productImgUrl}}
        {{ifnot productImgUrl}}
        <div class="sin-imagen">Imagen no disponible</div>
        {{endifnot productImgUrl}}
        <div class="producto-info">
          <p class="producto-categoria">{{categoryName}}</p>
          <h2>{{productName}}</h2>
          <p>{{productDescription}}</p>
          <p class="producto-precio">L {{productPrice}}</p>
          {{if inStock}}
          <p class="producto-stock">Disponibles: {{availableStock}}</p>
          <form method="post" action="index.php?page=Checkout_Carretilla">
            <input type="hidden" name="xsftoken" value="{{~xsftoken}}" />
            <input type="hidden" name="productId" value="{{productId}}" />
            <input type="hidden" name="cantidad" value="1" />
            <button class="primary width-full" type="submit" name="accion" value="agregar">Agregar a la carretilla</button>
          </form>
          {{endif inStock}}
          {{ifnot inStock}}
          <p class="producto-agotado">Agotado</p>
          {{endifnot inStock}}
        </div>
      </article>
    </div>
    {{endfor productos}}
  </section>
  {{endif hayProductos}}
</section>
