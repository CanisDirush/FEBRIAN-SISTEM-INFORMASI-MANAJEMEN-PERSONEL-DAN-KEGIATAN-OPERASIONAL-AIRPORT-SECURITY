
<?php
class M_grup extends CI_Model{

		function get_all_grup(){
			$hsl=$this->db->query("SELECT * FROM grup");
			return $hsl;
		}


		function hapus_grup($kode){
			$hsl=$this->db->query("DELETE FROM grup where id_grup=".$kode."");
			return $hsl;
		}

		public function add_grup($data){
			$this->db->insert("grup", $data);
			return true;
		}

		public function get_grup_by_id($id){
			$query = $this->db->get_where("grup", array("id_grup" => $id));
			return $result = $query->row_array();
		}

		public function edit_grup($data, $id){
			$this->db->where("id_grup", $id);
			$this->db->update("grup", $data);
			return true;
		}

}	
			