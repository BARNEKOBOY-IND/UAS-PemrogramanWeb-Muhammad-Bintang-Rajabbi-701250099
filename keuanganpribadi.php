<?php

class keuanganpribadi
{
    private $saldo;
    private $transaksi;

    public function __construct($saldoawal = 100000)
    {
        $this->saldo = (float) $saldoawal;
        $this->transaksi = [];
    }

    public function getsaldo()
    {
        return $this->saldo;
    }

    public function gettransaksi()
    {
        return $this->transaksi;
    }

    public function tambahtransaksi($keterangan, $jumlah, $jenis)
    {
        $keteranganbersih = trim((string) $keterangan);
        $nominal = (float) $jumlah;

        if ($keteranganbersih === '' || $nominal <= 0) {
            return false;
        }

    switch ($jenis) {
        case 'masuk':
            $labeljenis = 'pemasukan';
            $this->saldo += $nominal;
            break;

        case 'keluar':
            $labeljenis = 'pengeluaran';
            $this->saldo -= $nominal;
            break;

        default:
            return false;
    }

    $this ->transaksi[] = [
        'keterangan' => $keteranganbersih,
        'jenis' => $jenis,
        'label_jenis' => $labeljenis,
        'jumlah' => $nominal
    ];

    return true;

    }

    public function cekstatus()
    {
        if ($this->saldo >= 0) {
            return 'saldo aman';
        } else {
            return 'saldo minus';
        }
    }
    public function hitungtotal()
    {
        $tatol = [
            'masuk' => 0,
            'keluar'=> 0
        ];

        foreach ($this->transaksi as $item) {
            if ($item['jenis'] === 'masuk') {
                $tatol['masuk'] += $item ['jumlah'];
            } elseif ($item['jenis'] === 'keluar') {
                $total['keluar'] += $item['jumlah'];
            }
        }
        return $total;
    }
}