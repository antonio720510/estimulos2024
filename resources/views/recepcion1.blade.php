@extends('home')

@section('contenido')
    <style>
        .recepcion-page {
            max-width: 1100px;
            margin: 0 auto;
            padding-bottom: 30px;
        }

        .recepcion-heading {
            margin: 8px 0 22px;
        }

        .recepcion-heading h2 {
            margin: 0 0 6px;
            color: #263746;
            font-size: 26px;
            font-weight: 600;
        }

        .recepcion-heading p {
            margin: 0;
            color: #718096;
            font-size: 14px;
        }

        .recepcion-card {
            overflow: visible;
            border: 1px solid #e5eaf0;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(31, 45, 61, .07);
        }

        .recepcion-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 24px;
            border-bottom: 1px solid #edf0f4;
        }

        .recepcion-card-header h3 {
            margin: 0 0 4px;
            color: #263746;
            font-size: 18px;
            font-weight: 600;
        }

        .recepcion-card-header p {
            margin: 0;
            color: #718096;
            font-size: 13px;
        }

        .recepcion-count {
            min-width: 112px;
            padding: 9px 14px;
            border-radius: 8px;
            background: #f1f6fb;
            text-align: center;
        }

        .recepcion-count strong {
            display: block;
            color: #245b80;
            font-size: 22px;
            line-height: 1.1;
        }

        .recepcion-count span {
            color: #66798a;
            font-size: 11px;
        }

        .recepcion-card-body {
            padding: 24px;
        }

        .recepcion-label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 600;
        }

        .recepcion-help {
            margin: 7px 0 0;
            color: #7b8794;
            font-size: 12px;
        }

        #empleado {
            width: 100%;
        }

        #avisoCanjeGasolina {
            margin: 14px 0 0;
            border-radius: 6px;
        }

        .recepcion-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .recepcion-actions .btn {
            min-width: 135px;
            padding: 9px 16px;
            border-radius: 5px;
            font-weight: 600;
        }

        .recepcion-details {
            margin: 22px 0 0;
            padding: 18px;
            border: 1px solid #e8edf2;
            border-radius: 8px;
            background: #f8fafc;
        }

        .recepcion-details .row + .row {
            margin-top: 14px;
        }

        .recepcion-details label {
            margin: 8px 0 0;
            color: #536577;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .recepcion-card-header,
            .recepcion-card-body {
                padding: 17px;
            }

            .recepcion-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .recepcion-count {
                display: flex;
                align-items: baseline;
                gap: 8px;
                text-align: left;
            }

            .recepcion-count strong {
                font-size: 18px;
            }
        }
    </style>

    <div class="recepcion-page">
        <div class="recepcion-heading">
            <h2>Recepción de estímulos</h2>
            <p>Consulta la información del servidor público y registra su asistencia.</p>
        </div>

        @foreach (['success' => 'success', 'error' => 'danger', 'errorrfc' => 'danger', 'errorcp' => 'danger', 'errorclabe' => 'danger'] as $sessionKey => $alertType)
            @if ($message = Session::get($sessionKey))
                <div class="alert alert-{{ $alertType }} alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                    {{ $message }}
                </div>
            @endif
        @endforeach

        <section class="recepcion-card" aria-labelledby="recepcionCardTitle">
            <header class="recepcion-card-header">
                <div>
                    <h3 id="recepcionCardTitle">{{ Session::get('nombre') }}</h3>
                    <p>Selecciona a la persona para consultar sus datos de entrega.</p>
                </div>
                <div class="recepcion-count" aria-label="Total de registros">
                    <strong>{{ $est1[0]->total }}</strong>
                    <span>Registros atendidos</span>
                </div>
            </header>

            <div class="recepcion-card-body">
                <div id="divform1">
                    <div id="datosgrales" aria-live="polite"></div>

                    <form action="{{ route('recepcion1') }}" name="formRecepcion1" id="formRecepcion1" method="POST">
                        {{ csrf_field() }}

                        <label class="recepcion-label" for="empleado">Servidor público</label>
                        <select name="empleado" id="empleado" class="form-control" required>
                            <option value="">Selecciona clave o nombre del servidor público</option>
                            @foreach ($emps as $emp)
                                <option value="{{ $emp->numEmpleado }}"
                                    data-numempleado="{{ $emp->numEmpleado }}"
                                    data-nombre="{{ $emp->nombre }}"
                                    data-crucetipo="{{ $emp->crucetipo }}"
                                    data-fechaentregatargas="{{ $emp->fechaEntregaTarGas }}"
                                    data-mesa="{{ $emp->mesa }}"
                                    data-fechahoraentrega="{{ $emp->fechaentrega }} {{ $emp->horario }}">
                                    {{ $emp->numEmpleado }} - {{ $emp->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <p class="recepcion-help">Puedes buscar por número de empleado o por nombre.</p>

                        <div id="avisoCanjeGasolina" class="alert alert-warning" role="alert" style="display: none;">
                            <strong>Atención:</strong> Pase a la Mesa de Entrega de Tarjeta de Gasolina antes de recibir el estímulo.
                        </div>

                        <input type="hidden" id="paterno" name="paterno" value="">
                        <input type="hidden" id="materno" name="materno" value="">
                        <input type="hidden" id="nombre" name="nombre" value="">
                        <input type="hidden" id="recepcion" name="recepcion" value="uno">

                        <div class="recepcion-actions">
                            <button type="submit" class="btn btn-success" name="btnRecep1" id="btnRecep1" title="Registrar asistencia" value="Comprobante">
                                Registrar asistencia
                            </button>
                            <button type="reset" class="btn btn-default" id="btnReset" title="Restablecer formulario">
                                Restablecer
                            </button>
                        </div>
                    </form>

                    <div class="recepcion-details">
                        <div class="row fechaHora">
                            <div class="col-sm-4"><label for="fechaHora">Fecha y hora de entrega</label></div>
                            <div class="col-sm-8"><input type="text" name="fechaHora" id="fechaHora" readonly class="form-control"></div>
                        </div>
                        <div class="row mesa">
                            <div class="col-sm-4"><label for="mesa">Mesa asignada</label></div>
                            <div class="col-sm-8"><input type="text" name="mesa" id="mesa" readonly class="form-control"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop
