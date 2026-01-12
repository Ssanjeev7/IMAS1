<?php
    
    if(!isset($_POST['submit']))
    {
?>
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script type="text/javascript">
           
        </script>
        <form name="frm" method="post" action="">
            <center>
                <h1>Indicators - Rest of India "Booth Monitoring"  
    
                <h2>Select NID / SNID Round </h2>
                By : <select name="by" id="by" size="1" required >
                <option value="country">COUNTRY</option>	
                <option value="state">STATE</option>
                <option value="district">DISTRICT</option>
                <option value="block">BLOCK</option>
                </select>&nbsp;&nbsp;&nbsp;
				
				Round : <select name="round" id="round" size="1" required >
                <option value="Mar_24">MAR_24</option>	
                <option value="Jun_24">JUN_24</option>
                <option value="Aug_24">AUG_24</option>
                <option value="Dec_24">DEC_24</option>
				<option value="Feb_25">FEB_25</option>
                <option value="Oct_25">OCT_25</option>
				</select>&nbsp;&nbsp;&nbsp;
				               
				<input type="submit" name="submit" value="Download">
            </center>
        </form
<?php
    }
	
    if(isset($_POST['submit']))
    {
        ini_set('memory_limit', '2048M');
        ini_set('max_execution_time', 1000); 
        $con = mysqli_connect("localhost", "root", "", "polio_sia");
        if(mysqli_connect_errno())
            echo "Failed to connect to MySQL: ".mysqli_connect_error();

        date_default_timezone_set('Asia/Kolkata');
        $datime=date("dmY_His", time());

        $round=$_POST['round'];
        $round = mysqli_real_escape_string($con, $_POST['round']);
		$where="WHERE `round` = '$round'";
		
        if($_POST['by'] == 'country')
        {
            $grby = '';
            $gr_by = '\'India\' AS `COUNTRY`';
			$ord_by = '';
        }
        elseif($_POST['by'] == 'state')
        {
            $grby = 'GROUP BY `STATE`';
            $gr_by = '`STATE`';
			$ord_by = 'ORDER BY `STATE`';
        }
        elseif($_POST['by'] == 'district')
        {
            $grby = 'GROUP BY `STATE`,`DISTRICT`';
            $gr_by = '`STATE`,`DISTRICT`';
			$ord_by = 'ORDER BY `STATE`,`DISTRICT`';
        }
        elseif($_POST['by'] == 'block')
        {
            $grby = 'GROUP BY `STATE`,`DISTRICT`,`BLOCK`';
            $gr_by = '`STATE`,`DISTRICT`,`BLOCK`';
			$ord_by = 'ORDER BY `STATE`,`DISTRICT`, `BLOCK`';
        }       
		else
        {
           $grby = '';
            $gr_by = '';
			$ord_by = '';
        }

        $query = "SELECT $gr_by,ROUND,
		
		COUNT(*) AS `Total Booth Monitored`,
		
		SUM(`N_TEAM_MEMB_FW`) AS `No of Team Members found working`,
		
        SUM(IF(`BOOTH_ACCES` = 'Y', 1, 0)) AS `Number of Booth easily accessible to the community`,
        ROUND(SUM(IF(`BOOTH_ACCES` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth easily accessible to the community`,

        SUM(IF(`BOOTH_IEC` = 'Y', 1, 0)) AS `Number of Booth with IEC materials displayed`,
        ROUND(SUM(IF(`BOOTH_IEC` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth with IEC materials displayed`,

        SUM(IF(`N_TEAM_MEMB_FW` >= 1 AND `N_TEAM_NOT_MP` <> 0, 1, 0)) AS `Number of Booth with one or more team member not as per Microplan`,
        ROUND(SUM(IF(`N_TEAM_MEMB_FW` >= 1 AND `N_TEAM_NOT_MP` <> 0, 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth with one or more team member not as per Microplan`,

        SUM(IF(`N_VACC_TRAIN` = 0, 1, 0)) AS `Number of Booth with one or more team member found untrained`,
        ROUND(SUM(IF(`N_VACC_TRAIN` = 0, 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth with one or more team member found untrained`,

        SUM(IF(`BOOTH_RECEIVE_VACC` = 'Y', 1, 0)) AS `Number of Booth with vaccine supply as per requirement`,
        ROUND(SUM(IF(`BOOTH_RECEIVE_VACC` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth with vaccine supply as per requirement`,

        SUM(IF(`VVM_STAGE` = 'Y', 1, 0)) AS `Number of Booth with VVM in unusable stage`,
        ROUND(SUM(IF(`VVM_STAGE` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth with VVM in unusable stage`,

        SUM(IF(`KNOWLDG_VVM` = 'Y', 1, 0)) AS `Number of Booth where vaccinator has correct knowledge about VVM`,
        ROUND(SUM(IF(`KNOWLDG_VVM` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth where vaccinator has correct knowledge about VVM`,

        SUM(IF(`MARK_CORRECT` = 'Y', 1, 0)) AS `Number of Booth where team marked left little finger of children`,
        ROUND(SUM(IF(`MARK_CORRECT` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth where team marked left little finger of children`,

        SUM(IF(`MARK_TALLYSHEET` = 'Y', 1, 0)) AS `Number of Booth where team marked tally sheet correctly`,
        ROUND(SUM(IF(`MARK_TALLYSHEET` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth where team marked tally sheet correctly`,

        SUM(IF(`TALLY_USED_N_VACCINATED` = 'Y', 1, 0)) AS `Number of Booth where used vials tally with children vaccinated`,
        ROUND(SUM(IF(`TALLY_USED_N_VACCINATED` = 'Y', 1, 0)) / NULLIF(COUNT(*),0) * 100,0) AS `% Booth where used vials tally with children vaccinated`

   		FROM `roi_booth_2024` $where $grby $ord_by;";
		
		//echo $query; exit;
						
        $export = mysqli_query($con, $query) or die(mysqli_error($con));

        $header = "";
        $data = "";
        while($fieldinfo = mysqli_fetch_field($export))
            $header .= $fieldinfo->name."\t";

        while($row = mysqli_fetch_row($export))
        {
            $line = '';
            foreach($row as $value)
            {                                            
                if((!isset($value)) || ($value == ""))
                    $value = "\t";
                else
                {
                    $value = str_replace('"', '""', $value);
                    $value = '"'.$value.'"'."\t";
                }
                $line .= $value;
            }
            $data .= trim($line) . "\n";
        }
        $data = str_replace("\r", "", $data);

        if($data == "")
            $data = "\n(0) Records Found!\n";                        

        $footnote = "\nData Source: ROI Booth for the round of ".$round." as of ".date("d-m-Y H:i:s", time())."\n";

        $footnote_full_imm = "\n";

        header("Content-type: application/octet-stream");
        header("Content-Disposition: attachment; filename=SIA_Monitoring_Indicator{$datime}.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
        print "$header\n$data\n$footnote\n$footnote_full_imm";

        mysqli_close($con);

    }
?>