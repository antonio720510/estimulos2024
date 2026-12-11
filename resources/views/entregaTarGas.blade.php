@extends('home')

@section('contenido')
    <style>
        .tarjeta-page { max-width: 1000px; margin: 8px auto 30px; }
        .tarjeta-heading { margin-bottom: 22px; }
        .tarjeta-heading h2 { margin: 0 0 6px; color: #263746; font-size: 26px; font-weight: 600; }
        .tarjeta-heading p { margin: 0; color: #718096; }
        .tarjeta-card { overflow: visible; border: 1px solid #e5eaf0; border-radius: 10px; background: #fff; box-shadow: 0 5px 18px rgba(31, 45, 61, .07); }
        .tarjeta-card-header { padding: 20px 24px; border-bottom: 1px solid #edf0f4; }
        .tarjeta-card-header h3 { margin: 0 0 4px; color: #263746; font-size: 18px; font-weight: 600; }
        .tarjeta-card-header p { margin: 0; color: #718096; font-size: 13px; }
        .tarjeta-card-body { padding: 24px; }
        .tarjeta-label { display: block; margin-bottom: 8px; color: #34495e; font-weight: 600; }
        #empleadoTarGas { width: 100%; }
        .tarjeta-persona { margin-top: 20px; }
        .tarjeta-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        .tarjeta-actions .btn { min-width: 135px; padding: 9px 16px; font-weight: 600; }
        .tarjeta-result { margin-top: 22px; padding: 20px; border: 1px solid #dce9df; border-radius: 8px; background: #f6fbf7; }
        .tarjeta-result h4 { margin: 0 0 16px; color: #28633b; font-weight: 600; }
        .tarjeta-completada { margin: 40px auto; max-width: 700px; padding: 32px; border: 1px solid #dce9df; border-radius: 10px; background: #f6fbf7; }
        .tarjeta-completada h2 { margin: 0 0 24px; color: #28633b; font-size: 24px; font-weight: 600; text-align: center; }
        .tarjeta-completada dl { margin: 0 0 24px; }
        .tarjeta-completada dt { color: #536577; }
        .tarjeta-completada dd { margin-bottom: 12px; color: #263746; }
        .tarjeta-result dl { margin: 0; }
        .tarjeta-result dt { color: #536577; }
        .tarjeta-result dd { margin-bottom: 12px; color: #263746; }
        @media (max-width: 600px) { .tarjeta-card-header, .tarjeta-card-body { padding: 17px; } }
    </style>

    <div class="tarjeta-page">
        @if ($empleadoEntregado)
            <div class="tarjeta-completada" role="status">
                <h2>Tarjeta de gasolina entregada</h2>
                <dl class="row">
                    <dt class="col-sm-5">Fecha y hora para recibir el estímulo</dt>
                    <dd class="col-sm-7">{{ $empleadoEntregado->fechaentrega }} {{ $empleadoEntregado->horario }}</dd>
                    <dt class="col-sm-5">Mesa asignada para recibir el estímulo</dt>
                    <dd class="col-sm-7">{{ $empleadoEntregado->mesa }}</dd>
                </dl>
                <div class="text-center">
                    <a href="{{ route('mesaEntregaTarGas') }}" class="btn btn-primary">Volver a la página inicial</a>
                </div>
            </div>
        @else
            <div class="tarjeta-heading">
                <h2>Mesa de Entrega de Tarjeta de Gasolina</h2>
                <p>Busca a la persona y registra la fecha y hora en que recibe su tarjeta.</p>
            </div>

            @foreach (['success' => 'success', 'error' => 'danger'] as $sessionKey => $alertType)
                @if ($message = Session::get($sessionKey))
                    <div class="alert alert-{{ $alertType }} alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                        {{ $message }}
                    </div>
                @endif
            @endforeach

            <section class="tarjeta-card" aria-labelledby="tarjetaCardTitle">
                <header class="tarjeta-card-header">
                    <h3 id="tarjetaCardTitle">Entrega de tarjeta</h3>
                    <p>Solo aparecen personas con tarjeta pendiente de entrega.</p>
                </header>

                <div class="tarjeta-card-body">
                    <form action="{{ route('entregaTarGas') }}" method="POST">
                        {{ csrf_field() }}
                        <label for="empleadoTarGas" class="tarjeta-label">Servidor público</label>
                        <select name="empleado" id="empleadoTarGas" class="form-control" required>
                            <option value="">Selecciona clave o nombre del servidor público</option>
                            @foreach ($emps as $emp)
                                <option value="{{ $emp->numEmpleado }}">
                                    {{ $emp->numEmpleado }} - {{ $emp->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <div id="datosEmpleadoTarGas" class="tarjeta-persona" aria-live="polite"></div>
                        <div class="tarjeta-actions">
                            <button type="submit" class="btn btn-success" id="btnEntregarTarGas">Entregar</button>
                            <a href="{{ route('muestraRecepcion1') }}" class="btn btn-default">Volver a recepción</a>
                        </div>
                    </form>

                    @if ($emps->isEmpty())
                        <div class="alert alert-info" role="status" style="margin-top: 20px;">
                            No hay tarjetas de gasolina pendientes de entrega.
                        </div>
                    @endif
                </div>
            </section>
        @endif
    </div>
@stop
