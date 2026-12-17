<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "students".
 *
 * @property int $id
 * @property int $study_program_id
 * @property string $nim
 * @property string $name
 * @property string $birth_date
 * @property string $registered_date
 * @property string $entry_year
 * @property string $status
 * @property string|null $created_at
 *
 * @property CourseEnrollments[] $courseEnrollments
 * @property LecturePlans[] $lecturePlans
 * @property Presences[] $presences
 * @property StudyPrograms $studyProgram
 * @property Users $users
 */
class Students extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_LEAVE = 'leave';
    const STATUS_GRADUATED = 'graduated';
    const STATUS_INACTIVE = 'inactive';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'students';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 'active'],
            [['study_program_id', 'nim', 'name', 'birth_date', 'registered_date', 'entry_year'], 'required'],
            [['study_program_id'], 'integer'],
            [['birth_date', 'registered_date', 'entry_year', 'created_at'], 'safe'],
            [['status'], 'string'],
            [['nim'], 'string', 'max' => 30],
            [['name'], 'string', 'max' => 150],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['nim'], 'unique'],
            [['study_program_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyPrograms::class, 'targetAttribute' => ['study_program_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'study_program_id' => 'Study Program ID',
            'nim' => 'Nim',
            'name' => 'Name',
            'birth_date' => 'Birth Date',
            'registered_date' => 'Registered Date',
            'entry_year' => 'Entry Year',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[CourseEnrollments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseEnrollments()
    {
        return $this->hasMany(CourseEnrollments::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LecturePlans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLecturePlans()
    {
        return $this->hasMany(LecturePlans::class, ['id' => 'lecture_plan_id'])->viaTable('presences', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Presences]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPresences()
    {
        return $this->hasMany(Presences::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudyProgram]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyProgram()
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasOne(Users::class, ['student_id' => 'id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_ACTIVE => 'active',
            self::STATUS_LEAVE => 'leave',
            self::STATUS_GRADUATED => 'graduated',
            self::STATUS_INACTIVE => 'inactive',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function setStatusToActive()
    {
        $this->status = self::STATUS_ACTIVE;
    }

    /**
     * @return bool
     */
    public function isStatusLeave()
    {
        return $this->status === self::STATUS_LEAVE;
    }

    public function setStatusToLeave()
    {
        $this->status = self::STATUS_LEAVE;
    }

    /**
     * @return bool
     */
    public function isStatusGraduated()
    {
        return $this->status === self::STATUS_GRADUATED;
    }

    public function setStatusToGraduated()
    {
        $this->status = self::STATUS_GRADUATED;
    }

    /**
     * @return bool
     */
    public function isStatusInactive()
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function setStatusToInactive()
    {
        $this->status = self::STATUS_INACTIVE;
    }
}
