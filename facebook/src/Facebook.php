<?php

    namespace Omega;

    class Facebook extends Database

    {

        public $dbfacebook;


        public function __construct()
        {
            $this->dbfacebook = new Database('omega_facebook');
        }


        public function fbInsertPhotoComment($photo,$comment_id)
        {
            $query = "INSERT INTO comment_photo (photo,comment_id) VALUES ('" . $photo . "','" . $comment_id . "')";
            $data = $this->dbfacebook->insertData($query);
            return $data;

        }

        public function fbInsertVideoComment($video,$comment_id)
        {
            $query = "INSERT INTO comment_video (video,comment_id) VALUES ('" . $video . "','" . $comment_id . "')";
            $data = $this->dbfacebook->insertData($query);
            return $data;
        }

        public function fbInsertComment(Array $array)
        {
            $created_time = date('Y-m-d H:i:s', $array['created_time']);
            $query = "INSERT INTO comment (comment_id,parent_id,post_id,from_id,from_name,message,site,queue_name,created_time,photo,video) 
                    VALUES ('". $array['comment_id'] . "','" . $array['parent_id'] . "','" . $array['post_id'] . "','" . $array['from_id'] . "','" . $array['from_name'] . "','" . $array['message'] . "','" . $array['site'] . "','" . $array['queue_name'] . "', '$created_time','" . $array['photo'] . "','" . $array['video'] . "')";

            $data = $this->dbfacebook->insertData($query);
            return $data;

        }

        public function fbInsertPost(Array $array)
        {
            $created_time = date('Y-m-d H:i:s', $array['created_time']);
            $query = "INSERT INTO post (post_id,from_id,from_name,message,is_hidden,site,queue_name,created_time,photo,video) 
                    VALUES ('" . $array['post_id'] . "','" . $array['from_id'] . "','" . $array['from_name'] . "','" . $array['message'] . "','" . $array['is_hidden'] . "','" . $array['site'] . "','" . $array['queue_name'] . "', '$created_time','".$array['photo']."','".$array['video']."')";

            $data = $this->dbfacebook->insertData($query);
            return $data;


        }

        public function fbInsertPhotoPost(Array $array)
        {
            $query = "INSERT INTO post_photo (link,photo_id,post_id) VALUES ('".$array['link']."','".$array['photo_id']."','".$array['post_id']."')";
            $data = $this->dbfacebook->insertData($query);
            return $data;

        }


        public function fbInsertVideoPost(Array $array)
        {
            $query = "INSERT INTO post_video (link,video_id,post_id) VALUES ('" . $array['link'] . "','" . $array['video_id'] . "','" . $array['post_id'] . "')";
            $data = $this->dbfacebook->insertData($query);
            return $data;

        }


        public function fbInsertStatus(Array $array)
        {
            $created_time = date('Y-m-d H:i:s', $array['created_time']);
            $query = "INSERT INTO status (status_id,from_id,from_name,message,published,agent_id,site,queue_name,created_time,photo,video) 
                    VALUES ('" . $array['status_id'] . "','" . $array['from_id'] . "','" . $array['from_name'] . "','" . $array['message'] . "','" . $array['published'] . "','" . $array['agent_id'] . "','" . $array['site'] . "','" . $array['queue_name'] . "', '$created_time','" . $array['photo'] . "','" . $array['video'] . "')";

            $data = $this->dbfacebook->insertData($query);
            return $data;


        }

    }

?>