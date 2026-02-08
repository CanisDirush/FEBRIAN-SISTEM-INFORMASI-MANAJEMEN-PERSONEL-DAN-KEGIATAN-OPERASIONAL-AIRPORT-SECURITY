
<?php
class M_insiden extends CI_Model{

		function get_all_insiden(){
			if ($this->session->userdata('level')=="Personel") {
				$id_personel=$this->session->userdata('id_pengguna2');
				$hsl=$this->db->query("SELECT * FROM personel,insiden,grup,jabatan,jenis_insiden WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND insiden.id_personel=personel.id_personel AND insiden.id_jenis_insiden=jenis_insiden.id_jenis_insiden AND insiden.id_personel='$id_personel'");
			}else{
				$hsl=$this->db->query("SELECT * FROM personel,insiden,grup,jabatan,jenis_insiden WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND insiden.id_personel=personel.id_personel AND insiden.id_jenis_insiden=jenis_insiden.id_jenis_insiden");	
			}
			
			return $hsl;
		}


		function hapus_insiden($kode){
			$hsl=$this->db->query("DELETE FROM insiden where id_insiden=".$kode."");
			return $hsl;
		}

		public function add_insiden($data){
			$this->db->insert("insiden", $data);
			return true;
		}

		public function get_insiden_by_id($id){
			$query = $this->db->get_where("insiden", array("id_insiden" => $id));
			return $result = $query->row_array();
		}

		public function edit_insiden($data, $id){
			$this->db->where("id_insiden", $id);
			$this->db->update("insiden", $data);
			return true;
		}

}	
			