<section class="grid">
  <section class="depth-1 row col-12">
    <h1 class="col-12">Roles por Usuario</h1>
  </section>

  {{if mensaje}}
  <section class="row col-12">
    <div class="col-12" style="padding:10px; background:#d4edda; color:#155724; border-radius:4px;">
      <strong>{{mensaje}}</strong>
    </div>
  </section>
  {{endif mensaje}}

  {{if error}}
  <section class="row col-12">
    <div class="error col-12" style="padding:10px; background:#f8d7da; color:#721c24; border-radius:4px;">
      <strong>{{error}}</strong>
    </div>
  </section>
  {{endif error}}

  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">1. Seleccione un Usuario</h2>
    <table class="col-12">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        {{foreach usuarios}}
        <tr>
          <td>{{usercod}}</td>
          <td>{{username}}</td>
          <td>{{useremail}}</td>
          <td>{{userest}}</td>
          <td>
            <a href="index.php?page=Sec_UsuarioRoles&usercod={{usercod}}">Seleccionar</a>
          </td>
        </tr>
        {{endfor usuarios}}
      </tbody>
    </table>
  </section>

  {{if hasUsuario}}
  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">2. Roles Disponibles para: {{username}} ({{useremail}})</h2>
    {{if hasRolesDisponibles}}
    <table class="col-12">
      <thead>
        <tr>
          <th>Código</th>
          <th>Descripción</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        {{foreach rolesDisponibles}}
        <tr>
          <td>{{rolescod}}</td>
          <td>{{rolesdsc}}</td>
          <td>
            <a href="index.php?page=Sec_UsuarioRoles&usercod={{usercod}}&rolescod={{rolescod}}&accion=asignar">
              Asignar Rol
            </a>
          </td>
        </tr>
        {{endfor rolesDisponibles}}
      </tbody>
    </table>
    {{endif hasRolesDisponibles}}
  </section>

  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">3. Roles Asignados a: {{username}} ({{useremail}})</h2>
    <table class="col-12">
      <thead>
        <tr>
          <th>Código</th>
          <th>Descripción</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        {{foreach rolesAsignados}}
        <tr>
          <td>{{rolescod}}</td>
          <td>{{rolesdsc}}</td>
          <td>{{roleuserest}}</td>
          <td>
            <a href="index.php?page=Sec_UsuarioRoles&usercod={{usercod}}&rolescod={{rolescod}}&accion=activar">
              Activar
            </a>
            &nbsp;|&nbsp;
            <a href="index.php?page=Sec_UsuarioRoles&usercod={{usercod}}&rolescod={{rolescod}}&accion=inactivar">
              Inactivar
            </a>
          </td>
        </tr>
        {{endfor rolesAsignados}}
      </tbody>
    </table>
  </section>
  {{endif hasUsuario}}
</section>