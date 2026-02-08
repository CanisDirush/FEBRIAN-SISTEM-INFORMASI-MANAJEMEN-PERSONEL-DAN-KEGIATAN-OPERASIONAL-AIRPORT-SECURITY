<?php
class Report_model extends CI_Model {

    public function get_data_chart()
    {
        $this->db->select("k.nama_kecamatan, MONTH(p.tanggal_pengajuan) AS bulan, COUNT(*) as total");
        $this->db->from("pengajuan_bantuan p");
        $this->db->join("masyarakat m", "m.id_masyarakat = p.id_masyarakat");
        $this->db->join("kecamatan k", "k.id_kecamatan = m.id_kecamatan");
        $this->db->where("YEAR(p.tanggal_pengajuan)", date('Y'));
        $this->db->group_by("k.nama_kecamatan, bulan");
        $query = $this->db->get();
        return $query->result();
    }

    public function get_ranking()
    {
        $this->db->select("k.nama_kecamatan, COUNT(*) as total");
        $this->db->from("pengajuan_bantuan p");
        $this->db->join("masyarakat m", "m.id_masyarakat = p.id_masyarakat");
        $this->db->join("kecamatan k", "k.id_kecamatan = m.id_kecamatan");
        $this->db->where("YEAR(p.tanggal_pengajuan)", date('Y'));
        $this->db->group_by("k.nama_kecamatan");
        $this->db->order_by("total", "DESC");
        $query = $this->db->get();
        return $query->result();
    }

    public function get_data_chart2()
    {
        $this->db->select("k.nama_bidang, MONTH(p.tanggal_pengajuan) AS bulan, COUNT(*) as total");
        $this->db->from("pengajuan_bantuan p");
        $this->db->join("masyarakat m", "m.id_masyarakat = p.id_masyarakat");
        $this->db->join("bidang k", "k.id_bidang = p.id_bidang");
        $this->db->where("YEAR(p.tanggal_pengajuan)", date('Y'));
        $this->db->group_by("k.nama_bidang, bulan");
        $query = $this->db->get();
        return $query->result();
    }

    public function get_ranking2()
    {
        $this->db->select("k.nama_bidang, COUNT(*) as total");
        $this->db->from("pengajuan_bantuan p");
        $this->db->join("masyarakat m", "m.id_masyarakat = p.id_masyarakat");
        $this->db->join("bidang k", "k.id_bidang = p.id_bidang");
        $this->db->where("YEAR(p.tanggal_pengajuan)", date('Y'));
        $this->db->group_by("k.nama_bidang");
        $this->db->order_by("total", "DESC");
        $query = $this->db->get();
        return $query->result();
    }
}
?>
