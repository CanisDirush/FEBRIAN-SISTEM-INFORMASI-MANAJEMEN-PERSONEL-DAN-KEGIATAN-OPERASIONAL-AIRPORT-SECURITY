
<?php
class M_log_book extends CI_Model{

		function get_all_log_book(){
			if ($this->session->userdata('level')=="Personel") {
				$id_personel=$this->session->userdata('id_pengguna2');
				$hsl=$this->db->query("SELECT * FROM personel,log_book,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND log_book.id_personel=personel.id_personel AND log_book.id_personel='$id_personel'");
			}else{
				$hsl=$this->db->query("SELECT * FROM personel,log_book,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND log_book.id_personel=personel.id_personel");	
			}
			return $hsl;
		}


		function hapus_log_book($kode){
			$hsl=$this->db->query("DELETE FROM log_book where id_log_book=".$kode."");
			return $hsl;
		}

		public function add_log_book($data){
			$this->db->insert("log_book", $data);
			return true;
		}

		public function get_log_book_by_id($id){
			$query = $this->db->get_where("log_book", array("id_log_book" => $id));
			return $result = $query->row_array();
		}

		public function edit_log_book($data, $id){
			$this->db->where("id_log_book", $id);
			$this->db->update("log_book", $data);
			return true;
		}

}	
			