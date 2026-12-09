<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario de inicio de sesión (seguridad.users). No hereda de ModelBase.
 *
 * Reglas del DDL que la migración no aplica: ruta_firma y firma_cargada_en van juntas; ruta_firma no vacía.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $primaryKey = 'id_users';

    protected $fillable = ['id_colaborador', 'name', 'username', 'email', 'password', 'activo', 'ruta_firma', 'firma_cargada_en'];

    protected $hidden = ['password', 'remember_token'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'firma_cargada_en' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador', 'id_colaborador');
    }

    public function anexos(): HasMany
    {
        return $this->hasMany(Anexo::class, 'id_usuario_carga', 'id_users');
    }

    public function bitacorasConvocatoria(): HasMany
    {
        return $this->hasMany(BitacoraConvocatoria::class, 'id_usuario', 'id_users');
    }

    public function bitacorasSolicitud(): HasMany
    {
        return $this->hasMany(BitacoraSolicitud::class, 'id_usuario', 'id_users');
    }

    public function bitacorasEnvioPpi(): HasMany
    {
        return $this->hasMany(BitacoraEnvioPpi::class, 'id_usuario', 'id_users');
    }

    public function bitacorasRespuestaCompassion(): HasMany
    {
        return $this->hasMany(BitacoraRespuestaCompassion::class, 'id_usuario', 'id_users');
    }

    public function recorridos(): HasMany
    {
        return $this->hasMany(Recorrido::class, 'id_usuario_registro', 'id_users');
    }

    public function fichasFamiliar(): HasMany
    {
        return $this->hasMany(FichaFamiliar::class, 'id_usuario_registro', 'id_users');
    }

    public function evidenciasActividad(): HasMany
    {
        return $this->hasMany(EvidenciaActividad::class, 'id_usuario_carga', 'id_users');
    }

    public function actividadesComunitaria(): HasMany
    {
        return $this->hasMany(ActividadComunitaria::class, 'id_usuario_registro', 'id_users');
    }

    public function participacionesActividad(): HasMany
    {
        return $this->hasMany(ParticipacionActividad::class, 'id_usuario_registro', 'id_users');
    }

    public function casosSeguimiento(): HasMany
    {
        return $this->hasMany(CasoSeguimiento::class, 'id_usuario_registro', 'id_users');
    }

    public function evidenciasSeguimiento(): HasMany
    {
        return $this->hasMany(EvidenciaSeguimiento::class, 'id_usuario_carga', 'id_users');
    }

    public function revisionesSeguimiento(): HasMany
    {
        return $this->hasMany(RevisionSeguimiento::class, 'id_usuario_registro', 'id_users');
    }

    public function situacionesParticipante(): HasMany
    {
        return $this->hasMany(SituacionParticipante::class, 'id_usuario_responsable', 'id_users');
    }

    public function bitacorasAsignacion(): HasMany
    {
        return $this->hasMany(BitacoraAsignacion::class, 'id_usuario', 'id_users');
    }

    public function bitacorasSesion(): HasMany
    {
        return $this->hasMany(BitacoraSesion::class, 'id_usuario', 'id_users');
    }

    public function bitacorasAsistencia(): HasMany
    {
        return $this->hasMany(BitacoraAsistencia::class, 'id_usuario', 'id_users');
    }

    public function bitacorasRecorrido(): HasMany
    {
        return $this->hasMany(BitacoraRecorrido::class, 'id_usuario', 'id_users');
    }

    public function bitacorasFichaFamiliar(): HasMany
    {
        return $this->hasMany(BitacoraFichaFamiliar::class, 'id_usuario', 'id_users');
    }

    public function bitacorasAviso(): HasMany
    {
        return $this->hasMany(BitacoraAviso::class, 'id_usuario', 'id_users');
    }

    public function bitacorasCasoSeguimiento(): HasMany
    {
        return $this->hasMany(BitacoraCasoSeguimiento::class, 'id_usuario', 'id_users');
    }

    public function bitacorasSituacionParticipante(): HasMany
    {
        return $this->hasMany(BitacoraSituacionParticipante::class, 'id_usuario', 'id_users');
    }

    public function bitacorasParticipante(): HasMany
    {
        return $this->hasMany(BitacoraParticipante::class, 'id_usuario', 'id_users');
    }

    public function chequeosMedicoComoUsuarioRegistro(): HasMany
    {
        return $this->hasMany(ChequeoMedico::class, 'id_usuario_registro', 'id_users');
    }

    public function chequeosMedicoComoUsuarioFirma(): HasMany
    {
        return $this->hasMany(ChequeoMedico::class, 'id_usuario_firma', 'id_users');
    }

    public function aplicacionesVacuna(): HasMany
    {
        return $this->hasMany(AplicacionVacuna::class, 'id_usuario_registro', 'id_users');
    }

    public function atenciones(): HasMany
    {
        return $this->hasMany(Atencion::class, 'id_usuario_registro', 'id_users');
    }

    public function casosProteccion(): HasMany
    {
        return $this->hasMany(CasoProteccion::class, 'id_usuario_responsable', 'id_users');
    }

    public function seguimientosSalud(): HasMany
    {
        return $this->hasMany(SeguimientoSalud::class, 'id_usuario_responsable', 'id_users');
    }

    public function evolucionesSeguimiento(): HasMany
    {
        return $this->hasMany(EvolucionSeguimiento::class, 'id_usuario_registro', 'id_users');
    }

    public function adjuntosSalud(): HasMany
    {
        return $this->hasMany(AdjuntoSalud::class, 'id_usuario_carga', 'id_users');
    }

    public function bitacorasCasoProteccion(): HasMany
    {
        return $this->hasMany(BitacoraCasoProteccion::class, 'id_usuario', 'id_users');
    }

    public function bitacorasSeguimientoSalud(): HasMany
    {
        return $this->hasMany(BitacoraSeguimientoSalud::class, 'id_usuario', 'id_users');
    }

    public function registrosRacion(): HasMany
    {
        return $this->hasMany(RegistroRacion::class, 'id_usuario_registro', 'id_users');
    }

    public function solicitudesReembolso(): HasMany
    {
        return $this->hasMany(SolicitudReembolso::class, 'id_usuario_registro', 'id_users');
    }

    public function eventosTramite(): HasMany
    {
        return $this->hasMany(EventoTramite::class, 'id_usuario_registro', 'id_users');
    }

    public function documentosSolicitud(): HasMany
    {
        return $this->hasMany(DocumentoSolicitud::class, 'id_usuario_carga', 'id_users');
    }

    public function entregasCheque(): HasMany
    {
        return $this->hasMany(EntregaCheque::class, 'id_usuario_registro', 'id_users');
    }

    public function distribucionesAyuda(): HasMany
    {
        return $this->hasMany(DistribucionAyuda::class, 'id_usuario_registro', 'id_users');
    }

    public function entregasAyudaComoUsuarioRegistro(): HasMany
    {
        return $this->hasMany(EntregaAyuda::class, 'id_usuario_registro', 'id_users');
    }

    public function entregasAyudaComoUsuarioVerificacion(): HasMany
    {
        return $this->hasMany(EntregaAyuda::class, 'id_usuario_verificacion', 'id_users');
    }

    public function patrocinios(): HasMany
    {
        return $this->hasMany(Patrocinio::class, 'id_usuario_registro', 'id_users');
    }

    public function movimientosCarta(): HasMany
    {
        return $this->hasMany(MovimientoCarta::class, 'id_usuario_registro', 'id_users');
    }

    public function regalosComoUsuarioRegistro(): HasMany
    {
        return $this->hasMany(Regalo::class, 'id_usuario_registro', 'id_users');
    }

    public function regalosComoUsuarioEntrega(): HasMany
    {
        return $this->hasMany(Regalo::class, 'id_usuario_entrega', 'id_users');
    }

    public function evidenciasEntrega(): HasMany
    {
        return $this->hasMany(EvidenciaEntrega::class, 'id_usuario_carga', 'id_users');
    }

    public function bitacorasSolicitudReembolso(): HasMany
    {
        return $this->hasMany(BitacoraSolicitudReembolso::class, 'id_usuario', 'id_users');
    }

    public function bitacorasEventoTramite(): HasMany
    {
        return $this->hasMany(BitacoraEventoTramite::class, 'id_usuario', 'id_users');
    }

    public function bitacorasEntregaAyuda(): HasMany
    {
        return $this->hasMany(BitacoraEntregaAyuda::class, 'id_usuario', 'id_users');
    }

    public function bitacorasPatrocinio(): HasMany
    {
        return $this->hasMany(BitacoraPatrocinio::class, 'id_usuario', 'id_users');
    }

    public function metasIndicador(): HasMany
    {
        return $this->hasMany(MetaIndicador::class, 'id_usuario_registro', 'id_users');
    }

    public function evaluacionesIndividual(): HasMany
    {
        return $this->hasMany(EvaluacionIndividual::class, 'id_usuario_registro', 'id_users');
    }

    public function reconocimientos(): HasMany
    {
        return $this->hasMany(Reconocimiento::class, 'id_usuario_registro', 'id_users');
    }

    public function cierresPeriodo(): HasMany
    {
        return $this->hasMany(CierrePeriodo::class, 'id_usuario_apertura', 'id_users');
    }

    public function bitacorasCierre(): HasMany
    {
        return $this->hasMany(BitacoraCierre::class, 'id_usuario', 'id_users');
    }

    public function entregasReporte(): HasMany
    {
        return $this->hasMany(EntregaReporte::class, 'id_usuario_entrega', 'id_users');
    }

    public function usuariosRolComoUsuario(): HasMany
    {
        return $this->hasMany(UsuarioRol::class, 'id_usuario', 'id_users');
    }

    public function usuariosRolComoUsuarioAsigna(): HasMany
    {
        return $this->hasMany(UsuarioRol::class, 'id_usuario_asigna', 'id_users');
    }

    public function usuariosRolComoUsuarioRevoca(): HasMany
    {
        return $this->hasMany(UsuarioRol::class, 'id_usuario_revoca', 'id_users');
    }

    public function bitacorasEstadoBooleano(): HasMany
    {
        return $this->hasMany(BitacoraEstadoBooleano::class, 'id_usuario', 'id_users');
    }
}
