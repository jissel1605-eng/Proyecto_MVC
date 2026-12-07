<section class="fullCenter">
  <form
    class="grid"
    method="post"
    action="index.php?page=Productos_Producto&mode={{mode}}&id={{productId}}"
  >
    <section class="depth-1 row col-12 col-m-8 offset-m-2 col-xl-6 offset-xl-3">
      <h1 class="col-12">{{modeTitle}}</h1>
    </section>
    <section
      class="depth-1 py-5 row col-12 col-m-8 offset-m-2 col-xl-6 offset-xl-3"
    >
      <input type="hidden" name="xsrf" value="{{xsrf}}" />
      <input type="hidden" name="productId" value="{{productId}}" />

      <div class="row">
        <label
          class="col-12 col-m-4 flex align-center"
          for="productName"
        >Nombre</label>
        <div class="col-12 col-m-8"><input
            class="width-full"
            type="text"
            id="productName"
            name="productName"
            value="{{productName}}"
            {{readonly}}
          /></div>
        {{if errorName}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorName}}</div>{{endif errorName}}
      </div>

      <div class="row">
        <label
          class="col-12 col-m-4 flex align-center"
          for="categoryId"
        >Categoría</label>
        <div class="col-12 col-m-8">
          <select
            class="width-full"
            id="categoryId"
            name="categoryId"
            {{readonly}}
          >
            <option value="0">-- Seleccione --</option>
            {{foreach categorias}}
            <option
              value="{{categoryId}}"
              {{selected}}
            >{{categoryName}}</option>
            {{endfor categorias}}
          </select>
        </div>
        {{if errorCategory}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorCategory}}</div>{{endif errorCategory}}
      </div>

      <div class="row">
        <label
          class="col-12 col-m-4 flex align-center"
          for="productDescription"
        >Descripción</label>
        <div class="col-12 col-m-8"><textarea
            class="width-full"
            id="productDescription"
            name="productDescription"
            rows="3"
            {{readonly}}
          >{{productDescription}}</textarea></div>
        {{if errorDescription}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorDescription}}</div>{{endif errorDescription}}
      </div>

      <div class="row">
        <label
          class="col-12 col-m-4 flex align-center"
          for="productPrice"
        >Precio (L)</label>
        <div class="col-12 col-m-8"><input
            class="width-full"
            type="text"
            id="productPrice"
            name="productPrice"
            value="{{productPrice}}"
            {{readonly}}
          /></div>
        {{if errorPrice}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorPrice}}</div>{{endif errorPrice}}
      </div>

      <div class="row">
        <label
          class="col-12 col-m-4 flex align-center"
          for="productStock"
        >Stock</label>
        <div class="col-12 col-m-8"><input
            class="width-full"
            type="text"
            id="productStock"
            name="productStock"
            value="{{productStock}}"
            {{readonly}}
          /></div>
        {{if errorStock}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorStock}}</div>{{endif errorStock}}
      </div>

      <div class="row">
        <label class="col-12 col-m-4 flex align-center" for="productImgUrl">URL
          de imagen</label>
        <div class="col-12 col-m-8"><input
            class="width-full"
            type="text"
            id="productImgUrl"
            name="productImgUrl"
            value="{{productImgUrl}}"
            {{readonly}}
          /></div>
        {{if errorImg}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorImg}}</div>{{endif errorImg}}
      </div>

      <div class="row">
        <label
          class="col-12 col-m-4 flex align-center"
          for="productStatus"
        >Estado</label>
        <div class="col-12 col-m-8">
          <select
            class="width-full"
            id="productStatus"
            name="productStatus"
            {{readonly}}
          >
            <option value="ACT" {{selACT}}>Activo</option>
            <option value="INA" {{selINA}}>Inactivo</option>
          </select>
        </div>
        {{if errorStatus}}<div
          class="error col-12 py-2 col-m-8 offset-m-4"
        >{{errorStatus}}</div>{{endif errorStatus}}
      </div>

      {{if generalError}}<div
        class="row error px-4"
      >{{generalError}}</div>{{endif generalError}}

      <div class="row right flex-end px-4">
        <a
          class="link"
          href="index.php?page=Productos_Productos"
        >Regresar</a>&nbsp;&nbsp;
        {{if showAction}}<button
          class="primary"
          type="submit"
        >{{actionLabel}}</button>{{endif showAction}}
      </div>
    </section>
  </form>
</section>