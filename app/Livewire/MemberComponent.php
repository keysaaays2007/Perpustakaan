<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use function Livewire\store;

class MemberComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama, $telepon, $email, $alamat, $password, $cari, $id;
    public function render()
    {
        if ($this->cari != "") {
            $data['member'] = User::where('nama', 'like', '%' . $this->cari . '%')
                ->paginate(10);
        } else {
            $data['member'] = User::where('jenis', 'member')->paginate(10);
        }
        $layout['title'] = 'Kelola Member';   
        return view('livewire.member-component', $data)->layoutData($layout);
    }
    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'telepon' => 'required',
            'alamat' => 'required',
            'email' => 'required|',
        ],[
            'nama.required' => 'Nama Tidak Boleh Kosong!',
            'telepon.required' => 'Telepon Tidak Boleh Kosong!',
            'alamat.required' => 'Alamat Tidak Boleh Kosong!',
            'email.required' => 'Email Tidak Boleh Kosong!',
        ]);
        User::create([
            'nama' => $this->nama,
            'telepon' => $this->telepon,
            'alamat' => $this->alamat,
            'email' => $this->email,
            'jenis' => 'member',
        ]);
        session()->flash('success', 'Data Berhasil Disimpan!');
        return redirect()->route('member');
    }
    public function edit($id)
    {
        $member = User::find($id);
        $this->id = $member->id;
        $this->nama = $member->nama;
        $this->telepon = $member->telepon;
        $this->alamat = $member->alamat;
        $this->email = $member->email;
    }   
    public function update()
    {
        $member = User::find($this->id);
        $member->update([
            'nama' => $this->nama,
            'telepon' => $this->telepon,
            'alamat' => $this->alamat,
            'email' => $this->email,
            'jenis' => 'member',
        ]);
         session()->flash('success', 'Berhasil Diubah!');
         return redirect()->route('member');
    }
    public function confirm($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $member = User::find($this->id);
        $member->delete();
        session()->flash('success', 'Berhasil Dihapus!');
        return redirect()->route('member');
    }
}
