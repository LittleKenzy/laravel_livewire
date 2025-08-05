<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Employee as ModelEmployee;
use Livewire\WithPagination;

class Employee extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama;
    public $email;
    public $alamat;
    public $updateData = false;
    public $employee_id;
    public $katakunci;
    public $employee_selected_id = [];
    public $sortColumn = 'nama';
    public $sortDirection = 'asc';

    public function store()
    {
        $rules = [
            'nama' => 'required',
            'email' => 'required|email',
            'alamat' => 'required',
        ];
        $pesan = [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email tidak valid',
            'alamat.required' => 'Alamat tidak boleh kosong',
        ];

        $validated = $this->validate($rules, $pesan);
        ModelEmployee::create($validated);
        session()->flash('success', 'Data berhasil disimpan');

        $this->clear();
    }

    public function edit($id)
    {
        $data = ModelEmployee::find($id);
        $this->nama = $data->nama;
        $this->email = $data->email;
        $this->alamat = $data->alamat;

        $this->updateData = true;
        $this->employee_id = $id;
    }

    public function update()
    {
        $rules = [
            'nama' => 'required',
            'email' => 'required|email',
            'alamat' => 'required',
        ];
        $pesan = [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email tidak valid',
            'alamat.required' => 'Alamat tidak boleh kosong',
        ];

        $validated = $this->validate($rules, $pesan);
        $data = ModelEmployee::find($this->employee_id);
        $data->update($validated);
        session()->flash('success', 'Data berhasil diupdate');

        $this->clear();
    }

    public function clear()
    {
        $this->nama = '';
        $this->email = '';
        $this->alamat = '';

        $this->updateData = false;
        $this->employee_id = '';
        $this->employee_selected_id = [];
    }

    public function delete()
    {
        if ($this->employee_id != '') {
            $id = $this->employee_id;
            ModelEmployee::find($id)->delete();
        }
        if (count($this->employee_selected_id)) {
            for ($x = 0; $x < count($this->employee_selected_id); $x++) {
                ModelEmployee::find($this->employee_selected_id[$x])->delete();
            }
        }
        session()->flash('success', 'Data berhasil dihapus');
        $this->clear();
    }

    public function delete_confirmation($id)
    {
        if ($id != '') {
            $this->employee_id = $id;
        }
    }

    public function sort($columnName)
    {
        $this->sortColumn = $columnName;
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
    }

    public function render()
    {
        if ($this->katakunci != null) {
            $data = ModelEmployee::where('nama', 'like', '%' . $this->katakunci . '%')->orWhere('email', 'like', '%' . $this->katakunci . '%')->orWhere('alamat', 'like', '%' . $this->katakunci . '%')->orderBy($this->sortColumn, $this->sortDirection)->paginate(3);
        } else {
            $data = ModelEmployee::orderBy($this->sortColumn, $this->sortDirection)->paginate(3);
        }
        return view('livewire.employee', ['dataEmployees' => $data]);
    }
}
