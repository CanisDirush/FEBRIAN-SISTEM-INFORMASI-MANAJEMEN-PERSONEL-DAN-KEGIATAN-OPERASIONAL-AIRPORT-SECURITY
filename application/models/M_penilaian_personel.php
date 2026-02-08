
<?php
class M_penilaian_personel extends CI_Model{

		function get_all_penilaian_personel(){
			if ($this->session->userdata('level')=="Personel") {
				$id_personel=$this->session->userdata('id_pengguna2');
				$hsl=$this->db->query("SELECT * FROM personel,penilaian_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND penilaian_personel.id_personel=personel.id_personel AND penilaian_personel.id_personel='$id_personel'");
			}else{
				$hsl=$this->db->query("SELECT * FROM personel,penilaian_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND penilaian_personel.id_personel=personel.id_personel");	
			}
			return $hsl;
		}


		function hapus_penilaian_personel($kode){
			$hsl=$this->db->query("DELETE FROM penilaian_personel where id_penilaian_personel=".$kode."");
			return $hsl;
		}

		public function add_penilaian_personel($data){
			$this->db->insert("penilaian_personel", $data);
			return true;
		}

		public function get_penilaian_personel_by_id($id){
			$query = $this->db->get_where("penilaian_personel", array("id_penilaian_personel" => $id));
			return $result = $query->row_array();
		}

		public function edit_penilaian_personel($data, $id){
			$this->db->where("id_penilaian_personel", $id);
			$this->db->update("penilaian_personel", $data);
			return true;
		}

}	
			