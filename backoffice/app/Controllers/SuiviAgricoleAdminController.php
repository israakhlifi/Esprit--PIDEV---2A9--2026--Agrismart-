<?php
require_once __DIR__ . '/../../../config/database.php';

/** Back Office : administration des cultures et interventions (CRUD complet). */
class SuiviAgricoleAdminController extends Controller
{
    private PDO $db;
    public function __construct() { $this->db = Database::getConnexion(); }

    public function cultures(): void
    {
        $this->requireAdmin();
        $stmt = $this->db->query('SELECT c.*, p.nom AS parcelle_nom, e.nom AS exploitation_nom, u.nom AS agriculteur_nom
            FROM culture c INNER JOIN parcelle p ON p.id=c.parcelle_id
            INNER JOIN exploitation e ON e.id=p.exploitation_id
            INNER JOIN utilisateur u ON u.id=e.agriculteur_id ORDER BY c.id DESC');
        $cultures = $stmt->fetchAll();
        $this->render('suivi-cultures', compact('cultures'), 'Gestion des cultures', 'cultures');
    }

    public function cultureForm(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->query('SELECT p.id,p.nom,e.nom AS exploitation_nom,u.nom AS agriculteur_nom FROM parcelle p INNER JOIN exploitation e ON e.id=p.exploitation_id INNER JOIN utilisateur u ON u.id=e.agriculteur_id ORDER BY u.nom,e.nom,p.nom');
        $parcelles = $stmt->fetchAll();
        $target = null;
        if ($id) { $q=$this->db->prepare('SELECT * FROM culture WHERE id=?'); $q->execute([$id]); $target=$q->fetch(); if(!$target){flash('Culture introuvable.','danger');redirect('cultures');} }
        $errors=[];
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $p=(int)($_POST['parcelle_id']??0); $n=trim((string)($_POST['nom']??'')); $t=trim((string)($_POST['type_culture']??''));
            $s=(string)($_POST['date_semis']??''); $r=trim((string)($_POST['date_recolte_prevue']??'')); $st=(string)($_POST['statut']??'planifiee');
            $validDate=static function($d){$x=DateTime::createFromFormat('!Y-m-d',$d);return $x && $x->format('Y-m-d')===$d;};
            $q=$this->db->prepare('SELECT COUNT(*) FROM parcelle WHERE id=?');$q->execute([$p]);
            if((int)$q->fetchColumn()!==1)$errors['parcelle_id']='Parcelle invalide.';
            if(mb_strlen($n)<2||mb_strlen($n)>100)$errors['nom']='Nom : 2 à 100 caractères.';
            if(mb_strlen($t)<2||mb_strlen($t)>80)$errors['type_culture']='Type obligatoire (80 caractères maximum).';
            if(!$validDate($s))$errors['date_semis']='Date de semis invalide.';
            if($r!==''&&!$validDate($r))$errors['date_recolte_prevue']='Date de récolte invalide.';
            if($r!==''&&$validDate($s)&&$r<$s)$errors['date_recolte_prevue']='La récolte doit suivre le semis.';
            if(!in_array($st,['planifiee','en_cours','terminee'],true))$errors['statut']='Statut invalide.';
            if(!$errors){
                $data=[$p,$n,$t,$s,$r?:null,$st];
                if($id){$data[]=$id;$q=$this->db->prepare('UPDATE culture SET parcelle_id=?,nom=?,type_culture=?,date_semis=?,date_recolte_prevue=?,statut=? WHERE id=?');$q->execute($data);flash('Culture modifiée.');}
                else{$q=$this->db->prepare('INSERT INTO culture(parcelle_id,nom,type_culture,date_semis,date_recolte_prevue,statut) VALUES(?,?,?,?,?,?)');$q->execute($data);flash('Culture ajoutée.');}
                redirect('cultures');
            }
        }
        $this->render('suivi-culture-form',compact('target','parcelles','errors'),'Culture','cultures');
    }

    public function cultureDelete(): void
    {
        $this->requireAdmin(); if($_SERVER['REQUEST_METHOD']!=='POST')redirect('cultures');
        $q=$this->db->prepare('DELETE FROM culture WHERE id=?');$q->execute([(int)($_POST['id']??0)]);
        flash($q->rowCount()?'Culture supprimée (et ses interventions).':'Culture introuvable.',$q->rowCount()?'success':'danger');redirect('cultures');
    }

    public function interventions(): void
    {
        $this->requireAdmin();
        $q=$this->db->query('SELECT i.*,c.nom AS culture_nom,p.nom AS parcelle_nom FROM intervention i INNER JOIN culture c ON c.id=i.culture_id INNER JOIN parcelle p ON p.id=c.parcelle_id ORDER BY i.date_intervention DESC,i.id DESC');
        $interventions=$q->fetchAll();
        $this->render('suivi-interventions',compact('interventions'),'Gestion des interventions','interventions');
    }

    public function interventionForm(): void
    {
        $this->requireAdmin();$id=(int)($_GET['id']??0);$target=null;
        if($id){$q=$this->db->prepare('SELECT * FROM intervention WHERE id=?');$q->execute([$id]);$target=$q->fetch();if(!$target){flash('Intervention introuvable.','danger');redirect('interventions');}}
        $cultures=$this->db->query("SELECT c.id,c.nom,p.nom AS parcelle_nom FROM culture c INNER JOIN parcelle p ON p.id=c.parcelle_id ORDER BY c.nom")->fetchAll();
        $errors=[];
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $c=(int)($_POST['culture_id']??0);$t=(string)($_POST['type_intervention']??'');$d=(string)($_POST['date_intervention']??'');$desc=trim((string)($_POST['description']??''));$qr=trim(str_replace(',', '.',(string)($_POST['quantite']??'')));$u=trim((string)($_POST['unite']??''));
            $q=$this->db->prepare('SELECT date_semis,statut FROM culture WHERE id=?');$q->execute([$c]);$cult=$q->fetch();
            if(!$cult)$errors['culture_id']='Culture invalide.';
            if(!in_array($t,['irrigation','fertilisation','traitement','autre'],true))$errors['type_intervention']='Type invalide.';
            $dt=DateTime::createFromFormat('!Y-m-d',$d);
            if(!$dt||$dt->format('Y-m-d')!==$d||($cult&&$d<$cult['date_semis']))$errors['date_intervention']='Date invalide ou antérieure au semis.';
            if(mb_strlen($desc)<5||mb_strlen($desc)>500)$errors['description']='Description : 5 à 500 caractères.';
            if($qr!==''&&(!preg_match('/^\\d{1,8}(\\.\\d{1,2})?$/',$qr)||(float)$qr<=0))$errors['quantite']='Quantité positive attendue.';
            if($qr!==''&&($u===''||mb_strlen($u)>30))$errors['unite']='Unité obligatoire (30 caractères maximum).';
            if(!$id&&$cult&&$cult['statut']==='terminee')$errors['general']='Une culture terminée ne reçoit plus d’intervention.';
            if(!$errors){$data=[$c,$t,$d,$desc,$qr!==''?$qr:null,$u];if($id){$data[]=$id;$q=$this->db->prepare('UPDATE intervention SET culture_id=?,type_intervention=?,date_intervention=?,description=?,quantite=?,unite=? WHERE id=?');$q->execute($data);flash('Intervention modifiée.');}else{$q=$this->db->prepare('INSERT INTO intervention(culture_id,type_intervention,date_intervention,description,quantite,unite) VALUES(?,?,?,?,?,?)');$q->execute($data);flash('Intervention ajoutée.');}redirect('interventions');}
        }
        $this->render('suivi-intervention-form',compact('target','cultures','errors'),'Intervention','interventions');
    }

    public function interventionDelete(): void
    {
        $this->requireAdmin();if($_SERVER['REQUEST_METHOD']!=='POST')redirect('interventions');
        $q=$this->db->prepare('DELETE FROM intervention WHERE id=?');$q->execute([(int)($_POST['id']??0)]);
        flash($q->rowCount()?'Intervention supprimée.':'Intervention introuvable.',$q->rowCount()?'success':'danger');redirect('interventions');
    }
}
