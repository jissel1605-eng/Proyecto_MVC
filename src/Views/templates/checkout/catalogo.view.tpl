<section class="catalogo">
  <div class="catalogo-header">
    <div>
      <p class="catalogo-eyebrow">AYALA NATURAL</p>
      <h1>Catálogo de productos</h1>
      <p>Encuentra tus productos naturales y agrégalos a tu carretilla.</p>
    </div>
    <a class="catalogo-cart-link" href="index.php?page=Checkout_Carretilla">Ver carretilla</a>
  </div>

  <form class="catalogo-filters" method="get" action="index.php">
    <input type="hidden" name="page" value="Checkout_Catalogo" />
    <label>
      Buscar productos
      <input type="search" name="search" value="{{search}}" placeholder="Nombre o descripción" />
    </label>
    <label>
      Categoría
      <select name="categoryId">
        <option value="0">Todas las categorías</option>
        {{foreach categorias}}
        <option value="{{categoryId}}" {{selected}}>{{categoryName}}</option>
        {{endfor categorias}}
      </select>
    </label>
    <button class="primary" type="submit">Buscar</button>
  </form>

  {{ifnot hayProductos}}
  <p class="catalogo-empty">No se encontraron productos disponibles con esos filtros.</p>
  {{endifnot hayProductos}}

  {{if hayProductos}}
  <section class="catalogo-grid">
    {{foreach productos}}
    <article class="catalogo-card">
      <div class="catalogo-image">
        {{if productImgUrl}}
        <img src="{{productImgUrl}}" alt="{{productName}}" loading="lazy" />
        {{endif productImgUrl}}
        {{ifnot productImgUrl}}
        <div class="catalogo-no-image">Imagen no disponible</div>
        {{endifnot productImgUrl}}
      </div>
      <div class="catalogo-card-body">
        <p class="catalogo-category">{{categoryName}}</p>
        <h2>{{productName}}</h2>
        <p class="catalogo-description">{{productDescription}}</p>
        <p class="catalogo-price">L {{productPrice}}</p>
        {{if inStock}}
        <p class="catalogo-stock">Disponibles: {{availableStock}}</p>
        <form method="post" action="index.php?page=Checkout_Carretilla">
          <input type="hidden" name="xsrf" value="{{~xsrf}}" />
          <input type="hidden" name="productId" value="{{productId}}" />
          <input type="hidden" name="cantidad" value="1" />
          <button class="primary catalogo-add" type="submit" name="accion" value="agregar">
            Agregar a la carretilla
          </button>
        </form>
        {{endif inStock}}
        {{ifnot inStock}}
        <p class="catalogo-out-stock">Agotado</p>
        {{endifnot inStock}}
      </div>
    </article>
    {{endfor productos}}
  </section>
  {{endif hayProductos}}
</section>
