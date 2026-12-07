<section class="fullCenter">
  <form class="grid" method="post" action="index.php?page=Sec_OperadorCrear">
    <section class="depth-1 row col-12 col-m-8 offset-m-2 col-xl-6 offset-xl-3">
      <h1 class="col-12">Registrar Nuevo Operador</h1>
    </section>

    <section class="depth-1 py-5 row col-12 col-m-8 offset-m-2 col-xl-6 offset-xl-3">
      
      <div class="row">
        <label class="col-12 col-m-4 flex align-center" for="txtUsername">Nombre</label>
        <div class="col-12 col-m-8">
          <input class="width-full" type="text" id="txtUsername" name="txtUsername" value="{{txtUsername}}" />

        </div>
        {{if errorUsername}}
        <div class="error col-12 py-2 col-m-8 offset-m-4">{{errorUsername}}</div>
        {{endif errorUsername}}
      </div>

      <div class="row">
        <label class="col-12 col-m-4 flex align-center" for="txtEmail">Correo Electrónico</label>
        <div class="col-12 col-m-8">
          <input class="width-full" type="email" id="txtEmail" name="txtEmail" value="{{txtEmail}}" />
        </div>
        {{if errorEmail}}
        <div class="error col-12 py-2 col-m-8 offset-m-4">{{errorEmail}}</div>
        {{endif errorEmail}}
      </div>
      <div class="row">
        <label class="col-12 col-m-4 flex align-center" for="txtPswd">Contraseña</label>
        <div class="col-12 col-m-8">
          <input class="width-full" type="password" id="txtPswd" name="txtPswd" />
        </div>
        {{if errorPswd}}
        <div class="error col-12 py-2 col-m-8 offset-m-4">{{errorPswd}}</div>
        {{endif errorPswd}}
      </div>
      {{if generalError}}
      <div class="row error px-4">{{generalError}}</div>
      {{endif generalError}}
      <div class="row right flex-end px-4">
        <a class="link" href="index.php?page=Sec_UsuarioRoles">Regresar</a>&nbsp;&nbsp;
        <button class="primary" type="submit">Crear Operador</button>
      </div>
    </section>
  </form>
</section>