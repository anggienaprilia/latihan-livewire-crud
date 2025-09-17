{{-- <div>
    <div class="mb-3">
        <input type="text" class="form-control" wire:model.live="nama">
        <text-area class="form-control" wire:model.live="nama">
        <input type="radio" name="jenis_kelamin" value="laki-laki" wire:model.live="nama">Laki-Laki
        <input type="radio" name="jenis_kelamin" value="perempuan" wire:model.live="nama">Perempuan
        
        <select class="form-select" wire:model.live="nama">
            <option hidden>Pilih Jenis Kelamin</option>
            <option value="laki-laki">Laki-Laki</option>
            <option value="perempuan">Perempuan</option>
        </select>

        <input 
        @if($show_password == 'show')
            type="text"
        @else
            type="password" 
        @endif
            class="form-control" wire:model.live="nama">

        <input type="checkbox" wire:model.live="show_password" value="show">
        <label for="">Show Password</label>

    </div>
    Halo Nama Saya Adalah {{ $nama }}
</div> --}}

<div>
    <div class="mb-3">
        <input type="number" class="form-control" wire:model.live="keranjang">
    </div>
    <button class="btn btn-primary" wire:click="plus">+ plus</button>
    @if ($keranjang >= 1)    
        <button class="btn btn-danger" wire:click="minus">- minus</button>
    @endif
</div>