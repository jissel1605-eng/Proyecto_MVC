<section class="grid">
  <section class="depth-1 row col-12">
    <h1 class="col-12">Roles por Usuario</h1>
  </section>

  {{if mensaje}}
  <section class="row col-12">
    <div class="col-12 mensaje-ok">
      <strong>{{mensaje}}</strong>
    </div>
  </section>
  {{endif mensaje}}

  {{if error}}
  <section class="row col-12">
    <div class="col-12 mensaje-error">
      <strong>{{error}}</strong>
    </div>
  </section>
  {{endif error}}

  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">1. Seleccione un Usuario</h2>
    <section class="WWList col-12">
    <table>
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
  </section>

  {{if hasUsuario}}
  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">2. Roles Disponibles para: {{username}} ({{useremail}})</h2>
    {{if hasRolesDisponibles}}
    <section class="WWList col-12">
    <table>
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
    </section>
    {{endif hasRolesDisponibles}}
  </section>

  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">3. Roles Asignados a: {{username}} ({{useremail}})</h2>
    <section class="WWList col-12">
    <table>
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
  </section>
  {{endif hasUsuario}}
</section>