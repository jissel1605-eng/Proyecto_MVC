<section data-role="hero" class="hero-panel">
  <img src="https://www.comerciosayala.com/storage/sites/1/media/c6404132791cdb8f/w960.webp"
    alt="Entrada de la tienda Ayala Natural en La Ceiba" />
  <div data-role="hero-cta" class="hero-card">
    <span class="hero-lugar">La Ceiba, Atlántida</span>
    <h2>Tu tienda de medicina natural y suplementos</h2>
    <p>Vitaminas, tés, hierbas y productos para el cuidado del cuerpo.</p>
    <a href="index.php?page=Checkout_Catalogo">Ver el catálogo</a>
  </div>
</section>

<section data-role="categorias" class="seccion">
  <h2>¿Qué vas a encontrar?</h2>
  <div class="grid">
    <div class="col-12 col-m-6 col-l-3">
      <div data-role="card" class="card">
        <div data-role="card-header" class="card-header">
          <img src="public/imgs/landing/vitaminas.jpg" alt="Cápsulas blancas sobre una tabla de bambú" />
        </div>
        <div data-role="card-body" class="card-body">
          <h3>Vitaminas y suplementos</h3>
          <p>Magnesio, creatina, myo-inositol y más para tu día a día.</p>
        </div>
      </div>
    </div>
    <div class="col-12 col-m-6 col-l-3">
      <div data-role="card" class="card">
        <div data-role="card-header" class="card-header">
          <img src="public/imgs/landing/tes.jpg" alt="Mezcla de hierbas y pétalos secos en una taza" />
        </div>
        <div data-role="card-body" class="card-body">
          <h3>Matcha y tés</h3>
          <p>Matcha en polvo y tés para preparar en casa.</p>
        </div>
      </div>
    </div>
    <div class="col-12 col-m-6 col-l-3">
      <div data-role="card" class="card">
        <div data-role="card-header" class="card-header">
          <img src="public/imgs/landing/hierbas.jpg" alt="Ramos de plantas medicinales secas colgados" />
        </div>
        <div data-role="card-body" class="card-body">
          <h3>Hierbas y raíces</h3>
          <p>Cardo mariano, raíces en trozos y plantas medicinales.</p>
        </div>
      </div>
    </div>
    <div class="col-12 col-m-6 col-l-3">
      <div data-role="card" class="card">
        <div data-role="card-header" class="card-header">
          <img src="public/imgs/landing/cuidado.jpg" alt="Canasta de mimbre con hojas y flores" />
        </div>
        <div data-role="card-body" class="card-body">
          <h3>Cuidado del cuerpo</h3>
          <p>Sales de baño, jarabes y productos para sentirte bien.</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{if destacados}}
<section data-role="destacados" class="seccion">
  <h2>Productos destacados</h2>
  <div class="grid">
    {{foreach destacados}}
    <div class="col-12 col-m-6 col-l-3">
      <div data-role="card" class="card">
        <div data-role="card-header" class="card-header">
          <img src="{{productImgUrl}}" alt="{{productName}}" />
        </div>
        <div data-role="card-body" class="card-body">
          <span class="categoria">{{categoryName}}</span>
          <h3>{{productName}}</h3>
          <em>L {{productPrice}}</em>
        </div>
        <div data-role="card-footer" class="card-footer">
          <a href="index.php?page=Checkout_Catalogo">Comprar</a>
        </div>
      </div>
    </div>
    {{endfor destacados}}
  </div>
</section>
{{endif destacados}}

<section data-role="cta" class="cta">
  <h2>Compra en línea desde tu casa</h2>
  <p>Crea tu cuenta para agregar productos a tu carretilla y pagar con PayPal.</p>
  <a href="index.php?page=Sec_Register">Crear mi cuenta</a>
  <a href="index.php?page=Sec_Login" class="secundario">Ya tengo cuenta</a>
</section>

<p class="creditos">
  Fotos de categorías: Mx. Granger (CC0), Violette79 (CC BY 2.0), Sylwia Ufnalska (CC BY-SA 4.0) y Szalkijanos (CC BY-SA 4.0), en Wikimedia Commons.
</p>
