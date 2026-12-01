@extends("layouts.master")

@section('content')
    <form method="POST" action="{{ url('/validerEquipe') }}">
        {{ csrf_field() }}

        <h1>Ajout d'une equipe</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Numero Equipe :</label>
                <div class="col-md-6">
                    <input type="text" name="NumEqu" value="" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Code : </label>
                <div class="col-md-6">
                    <input type="text" name="code" value="" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">libelle : </label>
                <div class="col-md-6">
                    <input type="text" name="libelle" value="" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Secteur : Vous êtes</label>
                <div class="col-md-6">
                    <select class="form-select" name="secteur">
                        <option value="admin">admin</option>
                        <option value="vente">vente</option>
                        <option value="prod">prod</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/') }}'; ">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
