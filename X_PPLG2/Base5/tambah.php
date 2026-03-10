<html>
    <head>
        <title>tambah data</title>
    </head>
    <body>
    <from action="proses_tambah.php" method="get">
        <table>
            <tr>
              <td><label>no</label></td>
              <td><input type="number" name="no"></td>  
            </tr>
             <tr>
              <td><label>Mata Pelajaran</label></td>
              <td><input type="text" name="matpel"></td>  
            </tr>
            <tr>
              <td><label>Nama guru</label></td>
              <td><input type="text" name="guru"></td>  
            </tr>
             <tr>
              <td><label>Hari</label></td>
              <td><input type="text" name="hari"></td>  
            </tr>
            <tr>
                <td><input type="submit" value="kirim"><td>
            </tr>
        </table>
    </from>
    </body>
</html>