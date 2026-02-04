<form action="{{ route('search.results') }}" method="GET" class="row g-3">

    <div class="col-md-6">
        <label>Ville de départ</label>
        <select name="departure" class="form-control" required>
            @foreach($villes as $ville)
                <option value="{{ $ville->id }}">{{ $ville->nom_ville }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label>Ville d’arrivée</label>
        <select name="arrival" class="form-control" required>
            @foreach($villes as $ville)
                <option value="{{ $ville->id }}">{{ $ville->nom_ville }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>Date</label>
        <input type="date" name="date" class="form-control"
               min="{{ date('Y-m-d') }}" required>
    </div>

    <div class="col-md-4">
        <label>Voyageurs</label>
        <input type="number" name="voyageurs" min="1" max="10"
               class="form-control" required>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-primary w-100">
             Rechercher
        </button>
    </div>

</form>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    let dep = document.querySelector('[name="departure"]').value;
    let arr = document.querySelector('[name="arrival"]').value;

    if (dep === arr) {
        alert("La ville de départ et d’arrivée doivent être différentes");
        e.preventDefault();
    }
});
</script>

