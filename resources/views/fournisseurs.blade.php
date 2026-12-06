@extends('layouts.app')
@section('title', 'Fournisseurs')
@section('content')
    <h1>Liste des fournisseurs</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Ville</th>
                <th>Nombre d'articles</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($fournisseurs as $fournisseur)
                <tr>
                    <td>{{ $fournisseur->id }}</td>
                    <td>{{ $fournisseur->nom }}</td>
                    <td>{{ $fournisseur->ville }}</td>
                    <td>{{ $fournisseur->articles_count }}</td>
                    <td>
                        <form action="{{ route('fournisseur_delete', $fournisseur) }}" method="POST"
                            onsubmit="return confirm('Supprimer ce fournisseur ?');">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-danger"
                                onclick="openDeleteModal('{{ route('fournisseur_delete', $fournisseur) }}', '{{ $fournisseur->nom }}')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <h2>Supprimer le fournisseur</h2>
            <p>Voulez-vous vraiment supprimer <strong id="deleteName"></strong> ? Cette action est irréversible.</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeDeleteModal()">Annuler</button>
                    <button type="submit" class="btn-danger">Supprimer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('deleteModal');

        function openDeleteModal(action, name) {
            document.getElementById('deleteForm').action = action;
            document.getElementById('deleteName').textContent = name;
            modal.classList.add('active');
        }

        function closeDeleteModal() {
            modal.classList.remove('active');
        }

        // Close when clicking outside the box or pressing Escape
        modal.addEventListener('click', e => { if (e.target === modal) closeDeleteModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDeleteModal(); });
    </script>
@endsection