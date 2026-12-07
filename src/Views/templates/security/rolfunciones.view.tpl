<section class="grid">
  <section class="depth-1 row col-12">
    <h1 class="col-12">Funciones por Rol</h1>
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
    <h2 class="col-12">1. Seleccione un Rol</h2>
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
        {{foreach roles}}
        <tr>
          <td>{{rolescod}}</td>
          <td>{{rolesdsc}}</td>
          <td>{{rolesest}}</td>
          <td>
            <a href="index.php?page=Sec_RolFunciones&rolescod={{rolescod}}">Seleccionar</a>
          </td>
        </tr>
        {{endfor roles}}
      </tbody>
    </table>
  </section>

  {{if hasRol}}
  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">2. Funciones Disponibles para: {{rolescod}} ({{rolesdsc}})</h2>
    {{if hasFuncionesDisponibles}}
    <table class="col-12">
      <thead>
        <tr>
          <th>Descripción</th>
          <th>Tipo</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        {{foreach funcionesDisponibles}}
        <tr>
          <td>{{fndsc}}</td>
          <td>{{fntyp}}</td>
          <td>
            <a href="index.php?page=Sec_RolFunciones&rolescod={{rolescod}}&fncod={{fncod}}&accion=asignar">
              Asignar Función
            </a>
          </td>
        </tr>
        {{endfor funcionesDisponibles}}
      </tbody>
    </table>
    {{endif hasFuncionesDisponibles}}
  </section>

  <section class="depth-1 py-4 row col-12">
    <h2 class="col-12">3. Funciones Asignadas a: {{rolescod}} ({{rolesdsc}})</h2>
    <table class="col-12">
      <thead>
        <tr>
          <th>Función</th>
          <th>Descripción</th>
          <th>Tipo</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        {{foreach funcionesAsignadas}}
        <tr>
          <td>{{fncod}}</td>
          <td>{{fndsc}}</td>
          <td>{{fntyp}}</td>
          <td>{{fnrolest}}</td>
          <td>
            <a href="index.php?page=Sec_RolFunciones&rolescod={{rolescod}}&fncod={{fncod}}&accion=activar">
              Activar
            </a>
            &nbsp;|&nbsp;
            <a href="index.php?page=Sec_RolFunciones&rolescod={{rolescod}}&fncod={{fncod}}&accion=inactivar">
              Inactivar
            </a>
          </td>
        </tr>
        {{endfor funcionesAsignadas}}
      </tbody>
    </table>
  </section>
  {{endif hasRol}}
</section>