<x-app-layout>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="color:white">Daftar Mahasiswa</h1>
    <a href="{{ route('mahasiswas.create') }}" style="background:#2a0b3a; color:white; padding:10px 20px; border-radius:#6px; text-decoration:none;">
    ➕ Tambah Mahasiswa
    </a>
</div>

@foreach($mahasiswas as $mhs)
    <div style="background: white; border-radius:8px; padding:18px; margin-bottom:12px; border-left:4px solid #690682; display:flex; justify-content:space-between; align-items:center;">
        <div>
            <strong style="color: #331f37">{{ $mhs->nama }} </strong>
            <span style="color: #666; margin-left:8px;">{{ $mhs->nim }}</span>
            <span style="color: #666; margin-left:8px;">{{ $mhs->prodi }}</span>
            <span style="color: #690682; margin-left:8px; font-weight:bold;">IPK {{ $mhs->ipk }}</span>
        </div>
        <div style="display:flex; gap:8px;">
            @if ($mhs->user_id === auth()->id())
                <a href="{{  route('mahasiswas.edit', $mhs->id) }}" 
                    style="background: #6D28D9; color: white; padding: 6px 14px; border-radius: 5px; text-decoration: none; font-size: 13px;">Edit</a>

                <form method="POST" action="{{ route('mahasiswas.destroy', $mhs->id) }}">
                    @csrf
                    @method('delete')
                    <button type="submit"  onclick="return confirm('Hapus {{ $mhs->nama }} ?')" 
                            style="background: #DC2626; color: white; padding: 6px 14px; border: none; border-radius: 5px; cursor: pointer; font-size: 13px;">
                            Hapus</button>
                </form>
            @else
                <span style="color: #999; font-size: 13px; padding: 6px;">
                    (Data milik orang lain)</span>
            @endif
            <a href="{{ route('mahasiswas.edit', $mhs->id) }}" style="background: #A855F7; color:white; padding:6px 14px; border-radius:5px; text-decoration:none; font-size: 13px;">
            🔧 Edit
            </a>
            
            <form method="POST" action="{{ route('mahasiswas.destroy', $mhs->id) }}">
                @csrf
                @method('delete')
                <button type="submit" onclick="retun confirm('Hapus {{ $mhs->nama }}?')" style="background: #DC2626; color: white; padding: 6px 14px; border: none; border-radius: 5px; cursor: pointer; font-size: 13px;">
                🗑️ Hapus
                </button>
            </form>
        </div>
    </div>
@endforeach

@if($mahasiswas->isEmpty())
    <p style="color: #888; text-align: center; padding: 40px;">
    ❌ Belum Ada Data 
        <a href="{{ route('mahasiswas.create') }}">
        ➕ Tambah Sekarang
        </a>
    </p>
@endif
</x-app-layout>