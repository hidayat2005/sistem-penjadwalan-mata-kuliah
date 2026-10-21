# Laravel Project Structure & Development Standards

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Laravel Project Structure & Development Standards |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Framework** | Laravel 13 |
| **Architecture** | Clean Architecture + Repository Pattern |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim Arsitek Perangkat Lunak |
| **Referensi** | PRD, SRS, User Stories, Use Case, Activity Flow, Sequence, Domain Model, Database, ERD, Physical Schema, Architecture Blueprint |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Project Structure](#2-project-structure)
3. [Namespace Convention](#3-namespace-convention)
4. [Naming Convention](#4-naming-convention)
5. [Folder Responsibility](#5-folder-responsibility)
6. [Code Organization](#6-code-organization)
7. [Route Convention](#7-route-convention)
8. [Blade Convention](#8-blade-convention)
9. [Asset Convention](#9-asset-convention)
10. [Validation Convention](#10-validation-convention)
11. [Service Convention](#11-service-convention)
12. [Repository Convention](#12-repository-convention)
13. [Model Convention](#13-model-convention)
14. [Exception Handling](#14-exception-handling)
15. [Logging Convention](#15-logging-convention)
16. [Testing Convention](#16-testing-convention)
17. [Code Style](#17-code-style)
18. [Git Convention](#18-git-convention)
19. [Development Rules](#19-development-rules)
20. [Recommended Packages](#20-recommended-packages)
21. [Development Checklist](#21-development-checklist)
22. [Architecture Compliance Checklist](#22-architecture-compliance-checklist)
23. [Traceability Matrix](#23-traceability-matrix)
24. [Development Rules Summary](#24-development-rules-summary)
25. [Ringkasan](#25-ringkasan)
26. [Referensi Dokumen](#26-referensi-dokumen)
27. [Change Log](#27-change-log)
28. [Version History](#28-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Laravel Project Structure & Development Standards ini merupakan aturan resmi yang **WAJIB** dipatuhi seluruh developer selama proses pengembangan sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini memastikan:

- Konsistensi kode di seluruh tim
- Kualitas kode yang terjaga
- Kemudahan maintenance
- Scalability sistem
- Collaborative development yang efisien

## 1.2 Ruang Lingkup

Dokumen ini mencakup:

- Struktur folder project
- Konvensi penamaan
- Tanggung jawab setiap folder
- Organisasi kode
- Konvensi route, blade, asset
- Validasi, service, repository, model
- Error handling
- Logging
- Testing
- Code style
- Git workflow
- Development rules
- Recommended packages

## 1.3 Referensi

| No | Dokumen | Deskripsi |
|---|---|---|
| 1 | PRD | Product Requirement Document |
| 2 | SRS | Software Requirement Specification |
| 3 | User Stories | User Stories & Acceptance Criteria |
| 4 | Use Case | Use Case Specification |
| 5 | Activity Flow | Activity Flow Specification |
| 6 | Sequence Diagram | Sequence Diagram Specification |
| 7 | Domain Model | Domain Model & Class Diagram |
| 8 | Database Analysis | Database Requirement Analysis |
| 9 | ERD | Entity Relationship Diagram |
| 10 | Physical Schema | Physical Database Schema |
| 11 | Architecture Blueprint | Laravel Software Architecture Blueprint |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Framework** | Laravel 13 |
| **PHP Version** | 8.3+ |
| **Architecture** | Clean Architecture |
| **Pattern** | Repository + Service Layer |
| **Total Module** | 14 |
| **Coding Standard** | PSR-12 + Laravel Pint |
| **Testing Framework** | PestPHP |
| **Static Analysis** | PHPStan Level 8 |

---

# 2. Project Structure

## 2.1 Complete Project Structure

```
smart-academic/
├── app/
│   ├── Actions/
│   │   ├── Academic/
│   │   │   ├── CreateScheduleAction.php
│   │   │   ├── UpdateScheduleAction.php
│   │   │   └── DeleteScheduleAction.php
│   │   ├── Calendar/
│   │   │   ├── CreateCalendarEventAction.php
│   │   │   ├── UpdateCalendarEventAction.php
│   │   │   └── DeleteCalendarEventAction.php
│   │   ├── Course/
│   │   │   ├── CreateCourseAction.php
│   │   │   ├── UpdateCourseAction.php
│   │   │   └── ImportCoursesAction.php
│   │   ├── Exam/
│   │   │   ├── CreateExamScheduleAction.php
│   │   │   ├── UpdateExamScheduleAction.php
│   │   │   └── DeleteExamScheduleAction.php
│   │   ├── Room/
│   │   │   ├── CreateRoomAction.php
│   │   │   ├── UpdateRoomAction.php
│   │   │   └── DeleteRoomAction.php
│   │   └── Announcement/
│   │       ├── CreateAnnouncementAction.php
│   │       ├── UpdateAnnouncementAction.php
│   │       └── PublishAnnouncementAction.php
│   ├── Console/
│   │   └── Commands/
│   │       ├── ClearOldNotificationsCommand.php
│   │       ├── ClearOldAuditLogsCommand.php
│   │       ├── SendExamRemindersCommand.php
│   │       └── BackupDatabaseCommand.php
│   ├── Contracts/
│   │   ├── Repositories/
│   │   │   ├── UserRepositoryInterface.php
│   │   │   ├── RoleRepositoryInterface.php
│   │   │   ├── FacultyRepositoryInterface.php
│   │   │   ├── StudyProgramRepositoryInterface.php
│   │   │   ├── AcademicYearRepositoryInterface.php
│   │   │   ├── SemesterRepositoryInterface.php
│   │   │   ├── CourseRepositoryInterface.php
│   │   │   ├── BuildingRepositoryInterface.php
│   │   │   ├── RoomRepositoryInterface.php
│   │   │   ├── LecturerRepositoryInterface.php
│   │   │   ├── StudentRepositoryInterface.php
│   │   │   ├── ScheduleRepositoryInterface.php
│   │   │   ├── AcademicCalendarRepositoryInterface.php
│   │   │   ├── ExamScheduleRepositoryInterface.php
│   │   │   ├── AnnouncementRepositoryInterface.php
│   │   │   ├── NotificationRepositoryInterface.php
│   │   │   ├── SystemSettingRepositoryInterface.php
│   │   │   └── AuditLogRepositoryInterface.php
│   │   └── Services/
│   │       ├── DashboardServiceInterface.php
│   │       ├── AuthServiceInterface.php
│   │       ├── ScheduleServiceInterface.php
│   │       ├── CalendarServiceInterface.php
│   │       ├── ExamServiceInterface.php
│   │       ├── LecturerScheduleServiceInterface.php
│   │       ├── StudentScheduleServiceInterface.php
│   │       ├── CourseServiceInterface.php
│   │       ├── RoomServiceInterface.php
│   │       ├── RoomStatusServiceInterface.php
│   │       ├── AnnouncementServiceInterface.php
│   │       ├── NotificationServiceInterface.php
│   │       ├── ReportingServiceInterface.php
│   │       ├── SettingsServiceInterface.php
│   │       ├── ScheduleConflictServiceInterface.php
│   │       ├── ExportServiceInterface.php
│   │       ├── ImportServiceInterface.php
│   │       └── BackupServiceInterface.php
│   ├── DTOs/
│   │   ├── CreateScheduleDTO.php
│   │   ├── UpdateScheduleDTO.php
│   │   ├── CreateCourseDTO.php
│   │   ├── UpdateCourseDTO.php
│   │   ├── CreateRoomDTO.php
│   │   ├── UpdateRoomDTO.php
│   │   ├── CreateAnnouncementDTO.php
│   │   ├── UpdateAnnouncementDTO.php
│   │   ├── CreateExamScheduleDTO.php
│   │   ├── UpdateExamScheduleDTO.php
│   │   ├── DashboardStatisticsDTO.php
│   │   └── ConflictCheckDTO.php
│   ├── Enums/
│   │   ├── Day.php
│   │   ├── SemesterType.php
│   │   ├── RoomType.php
│   │   ├── RoomStatus.php
│   │   ├── ScheduleStatus.php
│   │   ├── CourseStatus.php
│   │   ├── ExamType.php
│   │   ├── ExamPeriod.php
│   │   ├── ExamStatus.php
│   │   ├── AnnouncementCategory.php
│   │   ├── AnnouncementPriority.php
│   │   ├── AnnouncementStatus.php
│   │   ├── NotificationType.php
│   │   ├── SettingType.php
│   │   ├── SettingGroup.php
│   │   ├── AuditAction.php
│   │   ├── Degree.php
│   │   └── EventType.php
│   ├── Events/
│   │   ├── ScheduleCreated.php
│   │   ├── ScheduleUpdated.php
│   │   ├── ScheduleDeleted.php
│   │   ├── ScheduleConflictDetected.php
│   │   ├── RoomStatusChanged.php
│   │   ├── AnnouncementPublished.php
│   │   ├── ExamReminder.php
│   │   └── UserLoggedIn.php
│   ├── Exceptions/
│   │   ├── ScheduleConflictException.php
│   │   ├── RoomMaintenanceException.php
│   │   ├── SemesterNotActiveException.php
│   │   ├── DataNotFoundException.php
│   │   ├── DuplicateDataException.php
│   │   ├── InvalidImportException.php
│   │   └── BackupFailedException.php
│   ├── Helpers/
│   │   ├── DateHelper.php
│   │   ├── TimeHelper.php
│   │   ├── NumberHelper.php
│   │   ├── StringHelper.php
│   │   └── FileHelper.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Dashboard/
│   │   │   │   └── DashboardController.php
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── LogoutController.php
│   │   │   ├── Academic/
│   │   │   │   └── ScheduleController.php
│   │   │   ├── Calendar/
│   │   │   │   └── CalendarController.php
│   │   │   ├── Exam/
│   │   │   │   └── ExamController.php
│   │   │   ├── Lecturer/
│   │   │   │   └── LecturerScheduleController.php
│   │   │   ├── Student/
│   │   │   │   └── StudentScheduleController.php
│   │   │   ├── Course/
│   │   │   │   └── CourseController.php
│   │   │   ├── Room/
│   │   │   │   └── RoomController.php
│   │   │   ├── RoomStatus/
│   │   │   │   └── RoomStatusController.php
│   │   │   ├── Announcement/
│   │   │   │   └── AnnouncementController.php
│   │   │   ├── Notification/
│   │   │   │   └── NotificationController.php
│   │   │   ├── Reporting/
│   │   │   │   └── ReportingController.php
│   │   │   ├── Settings/
│   │   │   │   └── SettingsController.php
│   │   │   └── Profile/
│   │   │       └── ProfileController.php
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php
│   │   │   ├── SuperAdminMiddleware.php
│   │   │   └── ActiveSemesterMiddleware.php
│   │   ├── Requests/
│   │   │   ├── Auth/
│   │   │   │   └── LoginRequest.php
│   │   │   ├── Academic/
│   │   │   │   ├── StoreScheduleRequest.php
│   │   │   │   └── UpdateScheduleRequest.php
│   │   │   ├── Calendar/
│   │   │   │   ├── StoreCalendarEventRequest.php
│   │   │   │   └── UpdateCalendarEventRequest.php
│   │   │   ├── Course/
│   │   │   │   ├── StoreCourseRequest.php
│   │   │   │   ├── UpdateCourseRequest.php
│   │   │   │   └── ImportCourseRequest.php
│   │   │   ├── Room/
│   │   │   │   ├── StoreRoomRequest.php
│   │   │   │   └── UpdateRoomRequest.php
│   │   │   ├── Exam/
│   │   │   │   ├── StoreExamScheduleRequest.php
│   │   │   │   └── UpdateExamScheduleRequest.php
│   │   │   ├── Announcement/
│   │   │   │   ├── StoreAnnouncementRequest.php
│   │   │   │   └── UpdateAnnouncementRequest.php
│   │   │   ├── Profile/
│   │   │   │   ├── UpdateProfileRequest.php
│   │   │   │   └── ChangePasswordRequest.php
│   │   │   └── Settings/
│   │   │       └── UpdateSettingsRequest.php
│   │   └── Resources/
│   │       ├── ScheduleResource.php
│   │       ├── CourseResource.php
│   │       ├── RoomResource.php
│   │       ├── LecturerResource.php
│   │       ├── StudentResource.php
│   │       ├── AnnouncementResource.php
│   │       ├── NotificationResource.php
│   │       └── CalendarEventResource.php
│   ├── Jobs/
│   │   ├── Notifications/
│   │   │   ├── SendScheduleNotificationJob.php
│   │   │   ├── SendRoomChangeNotificationJob.php
│   │   │   ├── SendAnnouncementNotificationJob.php
│   │   │   └── SendExamReminderJob.php
│   │   ├── Exports/
│   │   │   ├── ExportSchedulePdfJob.php
│   │   │   ├── ExportExamPdfJob.php
│   │   │   ├── ExportStudentIcsJob.php
│   │   │   ├── ExportCourseExcelJob.php
│   │   │   └── ExportRoomExcelJob.php
│   │   ├── Imports/
│   │   │   └── ImportCourseExcelJob.php
│   │   └── Maintenance/
│   │       ├── BackupDatabaseJob.php
│   │       ├── RestoreDatabaseJob.php
│   │       ├── ClearOldNotificationsJob.php
│   │       └── ClearOldAuditLogsJob.php
│   ├── Listeners/
│   │   ├── SendScheduleNotificationListener.php
│   │   ├── SendRoomChangeNotificationListener.php
│   │   ├── LogScheduleActivityListener.php
│   │   ├── DetectScheduleConflictListener.php
│   │   ├── UpdateRoomStatusListener.php
│   │   ├── SendAnnouncementNotificationListener.php
│   │   ├── LogUserActivityListener.php
│   │   ├── SendExamReminderListener.php
│   │   ├── ClearScheduleCacheListener.php
│   │   ├── ClearDashboardCacheListener.php
│   │   ├── LogSecurityEventListener.php
│   │   └── UpdateStatisticsListener.php
│   ├── Mail/
│   │   ├── ScheduleChangeMail.php
│   │   ├── RoomChangeMail.php
│   │   └── ExamReminderMail.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Faculty.php
│   │   ├── StudyProgram.php
│   │   ├── AcademicYear.php
│   │   ├── Semester.php
│   │   ├── Course.php
│   │   ├── Building.php
│   │   ├── Room.php
│   │   ├── Lecturer.php
│   │   ├── Student.php
│   │   ├── Schedule.php
│   │   ├── ScheduleStudent.php
│   │   ├── AcademicCalendar.php
│   │   ├── ExamSchedule.php
│   │   ├── Announcement.php
│   │   ├── Notification.php
│   │   ├── SystemSetting.php
│   │   └── AuditLog.php
│   ├── Notifications/
│   │   ├── Database/
│   │   │   ├── ScheduleChangeNotification.php
│   │   │   ├── RoomChangeNotification.php
│   │   │   ├── AnnouncementNotification.php
│   │   │   └── ExamReminderNotification.php
│   │   └── DatabaseNotification.php
│   ├── Observers/
│   │   ├── UserObserver.php
│   │   ├── ScheduleObserver.php
│   │   ├── RoomObserver.php
│   │   └── AnnouncementObserver.php
│   ├── Policies/
│   │   ├── SchedulePolicy.php
│   │   ├── CoursePolicy.php
│   │   ├── RoomPolicy.php
│   │   ├── BuildingPolicy.php
│   │   ├── AcademicCalendarPolicy.php
│   │   ├── ExamSchedulePolicy.php
│   │   ├── AnnouncementPolicy.php
│   │   ├── NotificationPolicy.php
│   │   ├── ProfilePolicy.php
│   │   ├── SettingsPolicy.php
│   │   ├── ReportPolicy.php
│   │   └── AuditLogPolicy.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   ├── BroadcastServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   ├── RouteServiceProvider.php
│   │   └── RepositoryServiceProvider.php
│   ├── Repositories/
│   │   ├── Eloquent/
│   │   │   ├── EloquentUserRepository.php
│   │   │   ├── EloquentRoleRepository.php
│   │   │   ├── EloquentFacultyRepository.php
│   │   │   ├── EloquentStudyProgramRepository.php
│   │   │   ├── EloquentAcademicYearRepository.php
│   │   │   ├── EloquentSemesterRepository.php
│   │   │   ├── EloquentCourseRepository.php
│   │   │   ├── EloquentBuildingRepository.php
│   │   │   ├── EloquentRoomRepository.php
│   │   │   ├── EloquentLecturerRepository.php
│   │   │   ├── EloquentStudentRepository.php
│   │   │   ├── EloquentScheduleRepository.php
│   │   │   ├── EloquentAcademicCalendarRepository.php
│   │   │   ├── EloquentExamScheduleRepository.php
│   │   │   ├── EloquentAnnouncementRepository.php
│   │   │   ├── EloquentNotificationRepository.php
│   │   │   ├── EloquentSystemSettingRepository.php
│   │   │   └── EloquentAuditLogRepository.php
│   │   └── Contracts/
│   │       ├── UserRepositoryInterface.php
│   │       ├── RoleRepositoryInterface.php
│   │       ├── FacultyRepositoryInterface.php
│   │       ├── StudyProgramRepositoryInterface.php
│   │       ├── AcademicYearRepositoryInterface.php
│   │       ├── SemesterRepositoryInterface.php
│   │       ├── CourseRepositoryInterface.php
│   │       ├── BuildingRepositoryInterface.php
│   │       ├── RoomRepositoryInterface.php
│   │       ├── LecturerRepositoryInterface.php
│   │       ├── StudentRepositoryInterface.php
│   │       ├── ScheduleRepositoryInterface.php
│   │       ├── AcademicCalendarRepositoryInterface.php
│   │       ├── ExamScheduleRepositoryInterface.php
│   │       ├── AnnouncementRepositoryInterface.php
│   │       ├── NotificationRepositoryInterface.php
│   │       ├── SystemSettingRepositoryInterface.php
│   │       └── AuditLogRepositoryInterface.php
│   ├── Rules/
│   │   ├── NoScheduleConflictRule.php
│   │   ├── UniqueCourseCodeRule.php
│   │   ├── UniqueRoomCodeRule.php
│   │   ├── ActiveSemesterRule.php
│   │   └── ValidTimeRangeRule.php
│   ├── Services/
│   │   ├── Dashboard/
│   │   │   └── DashboardService.php
│   │   ├── Auth/
│   │   │   └── AuthService.php
│   │   ├── Academic/
│   │   │   ├── ScheduleService.php
│   │   │   └── ScheduleConflictService.php
│   │   ├── Calendar/
│   │   │   └── CalendarService.php
│   │   ├── Exam/
│   │   │   └── ExamService.php
│   │   ├── Lecturer/
│   │   │   └── LecturerScheduleService.php
│   │   ├── Student/
│   │   │   └── StudentScheduleService.php
│   │   ├── Course/
│   │   │   └── CourseService.php
│   │   ├── Room/
│   │   │   ├── RoomService.php
│   │   │   └── RoomStatusService.php
│   │   ├── Announcement/
│   │   │   └── AnnouncementService.php
│   │   ├── Notification/
│   │   │   └── NotificationService.php
│   │   ├── Reporting/
│   │   │   └── ReportingService.php
│   │   ├── Settings/
│   │   │   └── SettingsService.php
│   │   ├── Export/
│   │   │   └── ExportService.php
│   │   ├── Import/
│   │   │   └── ImportService.php
│   │   └── Backup/
│   │       └── BackupService.php
│   ├── Traits/
│   │   ├── HasActivityLog.php
│   │   ├── HasFactory.php
│   │   ├── SoftDeletes.php
│   │   ├── Filterable.php
│   │   └── Auditable.php
│   └── View/
│       └── Components/
│           ├── Alert.php
│           ├── Badge.php
│           ├── Button.php
│           ├── Card.php
│           ├── DataTable.php
│           ├── Dropdown.php
│           ├── Form/
│           │   ├── Input.php
│           │   ├── Select.php
│           │   ├── Textarea.php
│           │   ├── Checkbox.php
│           │   ├── Radio.php
│           │   ├── DatePicker.php
│           │   ├── TimePicker.php
│           │   ├── FileUpload.php
│           │   └── FormGroup.php
│           ├── Modal.php
│           ├── Pagination.php
│           ├── Sidebar.php
│           └── Toast.php
├── bootstrap/
│   ├── app.php
│   └── cache/
├── config/
│   ├── app.php
│   ├── academic.php (custom)
│   ├── auth.php
│   ├── cache.php
│   ├── cors.php
│   ├── database.php
│   ├── hashing.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── scheduling.php (custom)
│   ├── session.php
│   └── services.php
├── database/
│   ├── factories/
│   │   ├── UserFactory.php
│   │   ├── RoleFactory.php
│   │   ├── FacultyFactory.php
│   │   ├── StudyProgramFactory.php
│   │   ├── AcademicYearFactory.php
│   │   ├── SemesterFactory.php
│   │   ├── CourseFactory.php
│   │   ├── BuildingFactory.php
│   │   ├── RoomFactory.php
│   │   ├── LecturerFactory.php
│   │   ├── StudentFactory.php
│   │   ├── ScheduleFactory.php
│   │   ├── AcademicCalendarFactory.php
│   │   ├── ExamScheduleFactory.php
│   │   ├── AnnouncementFactory.php
│   │   ├── NotificationFactory.php
│   │   ├── SystemSettingFactory.php
│   │   └── AuditLogFactory.php
│   ├── migrations/
│   │   ├── 001_create_roles_table.php
│   │   ├── 002_create_users_table.php
│   │   ├── 003_create_faculties_table.php
│   │   ├── 004_create_study_programs_table.php
│   │   ├── 005_create_academic_years_table.php
│   │   ├── 006_create_semesters_table.php
│   │   ├── 007_create_courses_table.php
│   │   ├── 008_create_buildings_table.php
│   │   ├── 009_create_rooms_table.php
│   │   ├── 010_create_lecturers_table.php
│   │   ├── 011_create_students_table.php
│   │   ├── 012_create_schedules_table.php
│   │   ├── 013_create_schedule_student_table.php
│   │   ├── 014_create_academic_calendars_table.php
│   │   ├── 015_create_exam_schedules_table.php
│   │   ├── 016_create_announcements_table.php
│   │   ├── 017_create_notifications_table.php
│   │   ├── 018_create_system_settings_table.php
│   │   └── 019_create_audit_logs_table.php
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       ├── FacultySeeder.php
│       ├── StudyProgramSeeder.php
│       ├── AcademicYearSeeder.php
│       ├── SemesterSeeder.php
│       ├── CourseSeeder.php
│       ├── BuildingSeeder.php
│       ├── RoomSeeder.php
│       ├── LecturerSeeder.php
│       ├── StudentSeeder.php
│       ├── ScheduleSeeder.php
│       ├── ExamScheduleSeeder.php
│       ├── AcademicCalendarSeeder.php
│       ├── AnnouncementSeeder.php
│       ├── NotificationSeeder.php
│       └── SystemSettingSeeder.php
├── docs/
│   ├── 01-prd/
│   ├── 02-srs/
│   ├── 03-user-stories/
│   ├── 04-use-case/
│   ├── 05-activity-diagram/
│   ├── 06-sequence-diagram/
│   ├── 07-domain-model/
│   ├── 08-database/
│   ├── 09-erd/
│   ├── 10-physical-database/
│   ├── 11-architecture/
│   ├── 12-development-standards/
│   ├── 13-coding-standard/
│   ├── 14-testing/
│   └── wireframe/
├── public/
│   ├── css/
│   ├── js/
│   ├── images/
│   ├── icons/
│   └── fonts/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── guest.blade.php
│       │   └── print.blade.php
│       ├── components/
│       │   ├── alert.blade.php
│       │   ├── badge.blade.php
│       │   ├── breadcrumb.blade.php
│       │   ├── button.blade.php
│       │   ├── card.blade.php
│       │   ├── data-table.blade.php
│       │   ├── dropdown.blade.php
│       │   ├── empty-state.blade.php
│       │   ├── loading.blade.php
│       │   ├── modal.blade.php
│       │   ├── pagination.blade.php
│       │   ├── sidebar.blade.php
│       │   ├── toast.blade.php
│       │   ├── stat-card.blade.php
│       │   └── form/
│       │       ├── input.blade.php
│       │       ├── select.blade.php
│       │       ├── textarea.blade.php
│       │       ├── checkbox.blade.php
│       │       ├── radio.blade.php
│       │       ├── date-picker.blade.php
│       │       ├── time-picker.blade.php
│       │       └── file-upload.blade.php
│       ├── dashboard/
│       │   ├── index.blade.php
│       │   ├── widgets/
│       │   │   ├── statistics.blade.php
│       │   │   ├── room-status.blade.php
│       │   │   ├── today-schedule.blade.php
│       │   │   ├── announcements.blade.php
│       │   │   └── calendar-mini.blade.php
│       │   └── partials/
│       │       └── ...
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── ...
│       ├── academic/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── show.blade.php
│       │   ├── partials/
│       │   │   ├── table.blade.php
│       │   │   ├── filter.blade.php
│       │   │   └── form.blade.php
│       │   └── modals/
│       │       ├── create.blade.php
│       │       ├── detail.blade.php
│       │       └── conflict.blade.php
│       ├── calendar/
│       │   ├── index.blade.php
│       │   ├── partials/
│       │   │   ├── calendar-grid.blade.php
│       │   │   ├── event-list.blade.php
│       │   │   └── legend.blade.php
│       │   └── modals/
│       │       └── create-event.blade.php
│       ├── exam/
│       │   ├── index.blade.php
│       │   ├── partials/
│       │   └── modals/
│       ├── lecturer/
│       │   ├── index.blade.php
│       │   └── partials/
│       ├── student/
│       │   ├── index.blade.php
│       │   └── partials/
│       ├── course/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── partials/
│       │   └── modals/
│       ├── room/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── partials/
│       │   │   └── room-card.blade.php
│       │   └── modals/
│       ├── room-status/
│       │   ├── index.blade.php
│       │   └── partials/
│       │       ├── room-grid.blade.php
│       │       └── room-finder.blade.php
│       ├── announcement/
│       │   ├── index.blade.php
│       │   ├── partials/
│       │   └── modals/
│       ├── notification/
│       │   ├── index.blade.php
│       │   └── partials/
│       ├── reporting/
│       │   ├── index.blade.php
│       │   └── partials/
│       ├── profile/
│       │   ├── index.blade.php
│       │   └── partials/
│       ├── settings/
│       │   ├── index.blade.php
│       │   └── partials/
│       │       ├── general.blade.php
│       │       ├── notification.blade.php
│       │       ├── schedule.blade.php
│       │       ├── room.blade.php
│       │       ├── security.blade.php
│       │       └── backup.blade.php
│       └── errors/
│           ├── 404.blade.php
│           ├── 403.blade.php
│           └── 500.blade.php
├── routes/
│   ├── web.php
│   ├── api.php
│   ├── console.php
│   └── channels.php
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Unit/
│   │   ├── Services/
│   │   ├── Repositories/
│   │   ├── Models/
│   │   └── Policies/
│   ├── Feature/
│   │   ├── Auth/
│   │   ├── Dashboard/
│   │   ├── Academic/
│   │   ├── Calendar/
│   │   ├── Exam/
│   │   ├── Course/
│   │   ├── Room/
│   │   ├── RoomStatus/
│   │   ├── Announcement/
│   │   ├── Notification/
│   │   ├── Reporting/
│   │   ├── Profile/
│   │   └── Settings/
│   └── TestCase.php
├── .env
├── .env.example
├── .gitignore
├── .php-cs-fixer.php
├── composer.json
├── package.json
├── phpstan.neon
├── pest.config.php
├── vite.config.js
└── README.md
```

---

# 3. Namespace Convention

## 3.1 Root Namespace

| Folder | Namespace | Contoh |
|---|---|---|
| app/ | App\ | App\ |
| app/Actions/ | App\Actions\ | App\Actions\Academic\CreateScheduleAction |
| app/Console/ | App\Console\ | App\Console\Commands\ClearOldNotificationsCommand |
| app/Contracts/ | App\Contracts\ | App\Contracts\Repositories\UserRepositoryInterface |
| app/DTOs/ | App\DTOs\ | App\DTOs\CreateScheduleDTO |
| app/Enums/ | App\Enums\ | App\Enums\Day |
| app/Events/ | App\Events\ | App\Events\ScheduleCreated |
| app/Exceptions/ | App\Exceptions\ | App\Exceptions\ScheduleConflictException |
| app/Helpers/ | App\Helpers\ | App\Helpers\DateHelper |
| app/Http/ | App\Http\ | App\Http\Controllers\Academic\ScheduleController |
| app/Jobs/ | App\Jobs\ | App\Jobs\Notifications\SendScheduleNotificationJob |
| app/Listeners/ | App\Listeners\ | App\Listeners\SendScheduleNotificationListener |
| app/Mail/ | App\Mail\ | App\Mail\ScheduleChangeMail |
| app/Models/ | App\Models\ | App\Models\Schedule |
| app/Notifications/ | App\Notifications\ | App\Notifications\Database\ScheduleChangeNotification |
| app/Observers/ | App\Observers\ | App\Observers\ScheduleObserver |
| app/Policies/ | App\Policies\ | App\Policies\SchedulePolicy |
| app/Providers/ | App\Providers\ | App\Providers\RepositoryServiceProvider |
| app/Repositories/ | App\Repositories\ | App\Repositories\Eloquent\EloquentScheduleRepository |
| app/Rules/ | App\Rules\ | App\Rules\NoScheduleConflictRule |
| app/Services/ | App\Services\ | App\Services\Academic\ScheduleService |
| app/Traits/ | App\Traits\ | App\Traits\HasActivityLog |
| app/View/ | App\View\ | App\View\Components\Card |

## 3.2 Sub-Namespace Convention

| Modul | Namespace |
|---|---|
| Dashboard | App\Http\Controllers\Dashboard\ |
| Auth | App\Http\Controllers\Auth\ |
| Academic | App\Http\Controllers\Academic\, App\Services\Academic\, App\Actions\Academic\ |
| Calendar | App\Http\Controllers\Calendar\, App\Services\Calendar\ |
| Exam | App\Http\Controllers\Exam\, App\Services\Exam\ |
| Lecturer | App\Http\Controllers\Lecturer\, App\Services\Lecturer\ |
| Student | App\Http\Controllers\Student\, App\Services\Student\ |
| Course | App\Http\Controllers\Course\, App\Services\Course\ |
| Room | App\Http\Controllers\Room\, App\Services\Room\ |
| RoomStatus | App\Http\Controllers\RoomStatus\, App\Services\RoomStatus\ |
| Announcement | App\Http\Controllers\Announcement\, App\Services\Announcement\ |
| Notification | App\Http\Controllers\Notification\, App\Services\Notification\ |
| Reporting | App\Http\Controllers\Reporting\, App\Services\Reporting\ |
| Settings | App\Http\Controllers\Settings\, App\Services\Settings\ |

---

# 4. Naming Convention

## 4.1 Controller Naming

| Tipe | Contoh |
|---|---|
| **Resource Controller** | ScheduleController, CourseController, RoomController |
| **Non-Resource Controller** | LoginController, DashboardController, RoomStatusController |
| **API Controller** | ScheduleController (di folder Api/) |
| **Prefix** | Academic\ScheduleController, Room\RoomController |

## 4.2 Service Naming

| Tipe | Contoh |
|---|---|
| **Service** | ScheduleService, CourseService, RoomService |
| **Service Interface** | ScheduleServiceInterface, CourseServiceInterface |
| **Conflict Service** | ScheduleConflictService |
| **Export Service** | ExportService |
| **Import Service** | ImportService |
| **Backup Service** | BackupService |

## 4.3 Repository Naming

| Tipe | Contoh |
|---|---|
| **Repository** | ScheduleRepository, CourseRepository, RoomRepository |
| **Repository Interface** | ScheduleRepositoryInterface, CourseRepositoryInterface |
| **Eloquent Repository** | EloquentScheduleRepository, EloquentCourseRepository |

## 4.4 FormRequest Naming

| Tipe | Contoh |
|---|---|
| **Store Request** | StoreScheduleRequest, StoreCourseRequest, StoreRoomRequest |
| **Update Request** | UpdateScheduleRequest, UpdateCourseRequest, UpdateRoomRequest |
| **Action Request** | ImportCourseRequest, LoginRequest, ChangePasswordRequest |

## 4.5 Model Naming

| Tipe | Contoh |
|---|---|
| **Model** | Schedule, Course, Room, User, Role |
| **Pivot Model** | ScheduleStudent |
| **Observer** | ScheduleObserver, RoomObserver |

## 4.6 Policy Naming

| Tipe | Contoh |
|---|---|
| **Policy** | SchedulePolicy, CoursePolicy, RoomPolicy |
| **Suffix** | Selalu "Policy" |

## 4.7 Event Naming

| Tipe | Contoh |
|---|---|
| **Event** | ScheduleCreated, ScheduleUpdated, ScheduleDeleted |
| **Suffix** | Created, Updated, Deleted, Detected |

## 4.8 Listener Naming

| Tipe | Contoh |
|---|---|
| **Listener** | SendScheduleNotificationListener, LogScheduleActivityListener |
| **Suffix** | Selalu "Listener" |

## 4.9 Job Naming

| Tipe | Contoh |
|---|---|
| **Job** | SendScheduleNotificationJob, ExportSchedulePdfJob |
| **Suffix** | Selalu "Job" |

## 4.10 Notification Naming

| Tipe | Contoh |
|---|---|
| **Notification** | ScheduleChangeNotification, RoomChangeNotification |
| **Suffix** | Notification |

## 4.11 Migration Naming

| Tipe | Contoh |
|---|---|
| **Create Table** | create_schedules_table |
| **Add Column** | add_status_to_schedules_table |
| **Drop Table** | drop_schedules_table |

## 4.12 Seeder Naming

| Tipe | Contoh |
|---|---|
| **Seeder** | RoleSeeder, ScheduleSeeder, CourseSeeder |
| **Suffix** | Selalu "Seeder" |

## 4.13 Factory Naming

| Tipe | Contoh |
|---|---|
| **Factory** | ScheduleFactory, CourseFactory, RoomFactory |
| **Suffix** | Selalu "Factory" |

## 4.14 Blade Naming

| Tipe | Contoh |
|---|---|
| **Page** | index.blade.php, create.blade.php, edit.blade.php, show.blade.php |
| **Partial** | table.blade.php, form.blade.php, filter.blade.php |
| **Modal** | create.blade.php, detail.blade.php, delete.blade.php |
| **Component** | card.blade.php, badge.blade.php, modal.blade.php |

---

# 5. Folder Responsibility

## 5.1 app/Root

| Folder | Tanggung Jawab | Isi |
|---|---|---|
| **Actions/** | Single-purpose operations | CreateScheduleAction, UpdateScheduleAction |
| **Console/** | CLI commands | Artisan commands, scheduled tasks |
| **Contracts/** | Interface definitions | Repository & Service interfaces |
| **DTOs/** | Data Transfer Objects | Data structures untuk passing data |
| **Enums/** | Enumeration types | Day, Status, Type enums |
| **Events/** | Domain events | Event classes |
| **Exceptions/** | Custom exceptions | Business exceptions |
| **Helpers/** | Utility functions | Helper classes |
| **Http/** | HTTP layer | Controllers, Requests, Middleware |
| **Jobs/** | Queue jobs | Async processing jobs |
| **Listeners/** | Event handlers | Listener classes |
| **Models/** | Eloquent models | Model classes |
| **Notifications/** | System notifications | Notification classes |
| **Observers/** | Model lifecycle | Observer classes |
| **Policies/** | Authorization | Policy classes |
| **Providers/** | Service providers | Container bindings |
| **Repositories/** | Data access | Repository interfaces & implementations |
| **Rules/** | Validation rules | Custom validation rules |
| **Services/** | Business logic | Service classes |
| **Traits/** | Reusable behaviors | Trait classes |
| **View/** | View components | Blade view components |

## 5.2 app/Http

| Folder | Tanggung Jawab | Isi |
|---|---|---|
| **Controllers/** | Handle HTTP requests | Controller classes |
| **Middleware/** | Cross-cutting concerns | Auth, Role, Rate limiting |
| **Requests/** | Input validation | FormRequest classes |
| **Resources/** | API transformation | Resource classes |

## 5.3 resources/views

| Folder | Tanggung Jawab | Isi |
|---|---|---|
| **layouts/** | Main layout templates | app.blade.php, guest.blade.php |
| **components/** | Reusable UI components | alert.blade.php, card.blade.php |
| **Module folders/** | Module-specific views | dashboard/, academic/, room/ |

---

# 6. Code Organization

## 6.1 Business Logic

| Letak | Komponen | Keterangan |
|---|---|---|
| **app/Services/** | Service Classes | Business logic utama |
| **app/Actions/** | Action Classes | Single-purpose operations |
| **app/Policies/** | Policy Classes | Authorization logic |

## 6.2 Validation

| Letak | Komponen | Keterangan |
|---|---|---|
| **app/Http/Requests/** | FormRequest Classes | Input validation |
| **app/Rules/** | Custom Rules | Validation rules kustom |
| **app/Enums/** | Enum validation | Validasi tipe data enum |

## 6.3 Persistence

| Letak | Komponen | Keterangan |
|---|---|---|
| **app/Repositories/** | Repository Classes | Data access abstraction |
| **app/Models/** | Model Classes | Eloquent ORM |
| **database/migrations/** | Migrations | Schema definition |

## 6.4 Presentation

| Letak | Komponen | Keterangan |
|---|---|---|
| **resources/views/** | Blade Templates | View rendering |
| **app/View/Components/** | View Components | Reusable UI |
| **app/Http/Resources/** | API Resources | JSON transformation |

## 6.5 Infrastructure

| Letak | Komponen | Keterangan |
|---|---|---|
| **app/Jobs/** | Queue Jobs | Async processing |
| **app/Mail/** | Mailable | Email sending |
| **app/Notifications/** | Notifications | System notifications |
| **app/Console/Commands/** | Commands | CLI operations |

---

# 7. Route Convention

## 7.1 Route File Organization

| File | Kegunaan |
|---|---|
| **routes/web.php** | Web routes (session-based auth) |
| **routes/api.php** | API routes (token-based auth) |
| **routes/console.php** | Console routes (scheduling) |

## 7.2 Route Group Structure

```php
// routes/web.php

// Guest Routes
Route::group(['middleware' => 'guest'], function () {
    // Login routes
});

// Authenticated Routes
Route::group(['middleware' => ['auth']], function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Academic Scheduling
    Route::group(['prefix' => 'schedules', 'as' => 'schedules.'], function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::get('/create', [ScheduleController::class, 'create'])->name('create');
        Route::post('/', [ScheduleController::class, 'store'])->name('store');
        Route::get('/{schedule}', [ScheduleController::class, 'show'])->name('show');
        Route::get('/{schedule}/edit', [ScheduleController::class, 'edit'])->name('edit');
        Route::put('/{schedule}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/{schedule}', [ScheduleController::class, 'destroy'])->name('destroy');
    });

    // Admin Routes
    Route::group(['middleware' => 'role:admin'], function () {
        // Course management
        Route::resource('courses', CourseController::class);
        // Room management
        Route::resource('rooms', RoomController::class);
        // Settings
        Route::resource('settings', SettingsController::class)->only(['index', 'update']);
    });
});
```

## 7.3 Route Naming Convention

| Tipe | Format | Contoh |
|---|---|---|
| **Index** | {module}.index | schedules.index |
| **Create** | {module}.create | schedules.create |
| **Store** | {module}.store | schedules.store |
| **Show** | {module}.show | schedules.show |
| **Edit** | {module}.edit | schedules.edit |
| **Update** | {module}.update | schedules.update |
| **Destroy** | {module}.destroy | schedules.destroy |
| **Custom** | {module}.{action} | schedules.check-conflict |

## 7.4 Route Prefix Convention

| Module | Prefix | As Name |
|---|---|---|
| Dashboard | /dashboard | dashboard |
| Academic | /schedules | schedules |
| Calendar | /calendar | calendar |
| Exam | /exams | exams |
| Lecturer | /lecturer-schedule | lecturer-schedule |
| Student | /student-schedule | student-schedule |
| Course | /courses | courses |
| Room | /rooms | rooms |
| Room Status | /room-status | room-status |
| Announcement | /announcements | announcements |
| Notification | /notifications | notifications |
| Reporting | /reports | reports |
| Settings | /settings | settings |
| Profile | /profile | profile |

---

# 8. Blade Convention

## 8.1 Folder Structure

| Folder | Isi |
|---|---|
| **layouts/** | Layout utama (app.blade.php, guest.blade.php) |
| **components/** | Reusable Blade components |
| **components/form/** | Form components (input, select, textarea) |
| **Module folders/** | Views per modul |
| **errors/** | Error pages (403, 404, 500) |

## 8.2 Blade Component Convention

| Tipe | Contoh |
|---|---|
| **Layout** | `<x-layouts.app>` |
| **Component** | `<x-card>`, `<x-badge>`, `<x-button>` |
| **Form Component** | `<x-form.input>`, `<x-form.select>` |
| **Section** | `@section('content')` |
| **Stack** | `@push('scripts')` |
| **Slot** | `<x-slot:title>` |

## 8.3 Blade File Naming

| Tipe | Format | Contoh |
|---|---|---|
| **Page** | index/create/edit/show.blade.php | index.blade.php |
| **Partial** | partial-{name}.blade.php | partial-table.blade.php |
| **Modal** | modals/{name}.blade.php | modals/create.blade.php |
| **Widget** | widgets/{name}.blade.php | widgets/statistics.blade.php |

## 8.4 Blade Data Passing

| Tipe | Contoh |
|---|---|
| **View** | `view('academic.index', ['schedules' => $schedules])` |
| **Component** | `<x-card title="Data Jadwal">` |
| **Form** | `<x-form.input name="code" label="Kode" :value="$old('code')" />` |

---

# 9. Asset Convention

## 9.1 Folder Structure

| Folder | Isi |
|---|---|
| **resources/css/** | Custom CSS files |
| **resources/js/** | Custom JavaScript files |
| **public/css/** | Compiled CSS |
| **public/js/** | Compiled JS |
| **public/images/** | Image assets |
| **public/icons/** | Icon assets |
| **public/fonts/** | Font files |

## 9.2 Build Tool

| Tool | Kegunaan |
|---|---|
| **Vite** | Modern build tool untuk Laravel |
| **Tailwind CSS** | Utility-first CSS framework |

## 9.3 Asset Naming

| Tipe | Format | Contoh |
|---|---|---|
| **CSS** | {module}.css | schedule.css |
| **JS** | {module}.js | schedule.js |
| **Image** | {name}.{ext} | logo.png |
| **Icon** | {name}.svg | edit.svg |

---

# 10. Validation Convention

## 10.1 FormRequest Usage

| Aturan | Keterangan |
|---|---|
| **WAJIB gunakan FormRequest** | Tidak boleh validasi di Controller |
| **Store Request** | Untuk create data |
| **Update Request** | Untuk update data |
| **Custom Request** | Untuk kebutuhan spesifik |

## 10.2 FormRequest Structure

```php
<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Schedule::class);
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'lecturer_id' => ['required', 'exists:lecturers,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'class_name' => ['required', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Mata kuliah wajib dipilih',
            'course_id.exists' => 'Mata kuliah tidak valid',
            'start_time.after' => 'Jam selesai harus lebih besar dari jam mulai',
        ];
    }
}
```

## 10.3 Validation Rules Reference

| Rule | Deskripsi |
|---|---|
| required | Field wajib diisi |
| exists:table,column | Harus ada di database |
| unique:table,column | Harus unik |
| string | Harus string |
| max:255 | Maksimal 255 karakter |
| min:8 | Minimal 8 karakter |
| email | Format email valid |
| date_format:format | Format tanggal |
| after:field | Setelah field lain |
| in:val1,val2 | Harus salah satu dari nilai |
| integer | Harus integer |
| numeric | Harus numeric |
| boolean | Harus boolean |
| array | Harus array |
| nullable | Boleh kosong |

---

# 11. Service Convention

## 11.1 Service Structure

| Aturan | Keterangan |
|---|---|
| **WAJIB gunakan Service** | Business logic tidak boleh di Controller |
| **Interface** | Setiap Service harus punya Interface |
| **DI** | Gunakan Dependency Injection |
| **Single Responsibility** | Satu Service untuk satu concern |

## 11.2 Service Pattern

```php
<?php

namespace App\Services\Academic;

use App\Contracts\Services\ScheduleServiceInterface;
use App\Contracts\Repositories\ScheduleRepositoryInterface;
use App\DTOs\CreateScheduleDTO;
use App\Events\ScheduleCreated;

class ScheduleService implements ScheduleServiceInterface
{
    public function __construct(
        private readonly ScheduleRepositoryInterface $scheduleRepository,
        private readonly ScheduleConflictServiceInterface $conflictService
    ) {}

    public function createSchedule(CreateScheduleDTO $dto): Schedule
    {
        // Business logic
        $conflict = $this->conflictService->checkAllConflicts($dto);
        if ($conflict->hasConflict()) {
            throw new ScheduleConflictException($conflict);
        }

        $schedule = $this->scheduleRepository->create($dto->toArray());

        event(new ScheduleCreated($schedule));

        return $schedule;
    }
}
```

## 11.3 Service Rules

| Aturan | Keterangan |
|---|---|
| **Tidak boleh akses View** | Service tidak boleh return View |
| **Tidak boleh akses Request** | Service tidak boleh akses Request langsung |
| **Tidak boleh validasi** | Validasi di FormRequest |
| **Return typed** | Selalu gunakan return type |
| **Exception handling** | Gunakan custom exception |

---

# 12. Repository Convention

## 12.1 Repository Structure

| Aturan | Keterangan |
|---|---|
| **WAJIB gunakan Repository** | Data access tidak boleh di Controller/Service |
| **Interface** | Setiap Repository harus punya Interface |
| **DI** | Gunakan Dependency Injection |
| **Eloquent Implementation** | Gunakan Eloquent untuk implementation |

## 12.2 Repository Pattern

```php
<?php

namespace App\Contracts\Repositories;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;

interface ScheduleRepositoryInterface
{
    public function findById(int $id): ?Schedule;
    public function findBySemester(int $semesterId): Collection;
    public function findByLecturer(int $lecturerId): Collection;
    public function findByRoom(int $roomId): Collection;
    public function create(array $data): Schedule;
    public function update(int $id, array $data): Schedule;
    public function delete(int $id): bool;
}

<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\ScheduleRepositoryInterface;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;

class EloquentScheduleRepository implements ScheduleRepositoryInterface
{
    public function __construct(
        private readonly Schedule $model
    ) {}

    public function findById(int $id): ?Schedule
    {
        return $this->model->find($id);
    }

    public function create(array $data): Schedule
    {
        return $this->model->create($data);
    }
}
```

## 12.3 Repository Rules

| Aturan | Keterangan |
|---|---|
| **Tidak boleh Business Logic** | Hanya data access |
| **Tidak boleh akses Request** | Tidak boleh akses Request |
| **Return typed** | Selalu gunakan return type |
| **Use Model** | Gunakan Eloquent Model |

---

# 13. Model Convention

## 13.1 Mass Assignment

| Aturan | Keterangan |
|---|---|
| **Gunakan $fillable** | Jangan gunakan $guarded |
| **Selalu define** | Wajib definefillable untuk setiap model |

## 13.2 Relationship

| Tipe | Method | Return |
|---|---|---|
| **BelongsTo** | public function user(): BelongsTo | $this->belongsTo(User::class) |
| **HasOne** | public function lecturer(): HasOne | $this->hasOne(Lecturer::class) |
| **HasMany** | public function schedules(): HasMany | $this->hasMany(Schedule::class) |
| **BelongsToMany** | public function students(): BelongsToMany | $this->belongsToMany(Student::class) |

## 13.3 Accessor

| Aturan | Keterangan |
|---|---|
| **Gunakan getAttribute** | public function getFullNameAttribute() |
| **Return typed** | Selalu gunakan return type |
| **Immutable** | Accessor tidak boleh mengubah data |

## 13.4 Mutator

| Aturan | Keterangan |
|---|---|
| **Gunakan setAttribute** | public function setPasswordAttribute($value) |
| **Hash password** | Gunakan Hash::make() |

## 13.5 Scope

| Aturan | Keterangan |
|---|---|
| **Gunakan scope** | public function scopeActive($query) |
| **Prefix scope** | Selalu gunakan prefix "scope" |
| **Return query** | Return $query |

## 13.6 Casting

| Tipe | Cast |
|---|---|
| **Boolean** | 'is_active' => 'boolean' |
| **Date** | 'created_at' => 'datetime' |
| **JSON** | 'facilities' => 'array' |
| **Enum** | 'status' => RoomStatus::class |

## 13.7 Soft Delete

| Aturan | Keterangan |
|---|---|
| **Gunakan trait** | use SoftDeletes; |
| **Column** | deleted_at |
| **Query** | withTrashed(), onlyTrashed(), forceDelete() |

---

# 14. Exception Handling

## 14.1 Custom Exception

| Exception | Deskripsi |
|---|---|
| **ScheduleConflictException** | Bentrok jadwal terdeteksi |
| **RoomMaintenanceException** | Ruangan dalam status maintenance |
| **SemesterNotActiveException** | Semester tidak aktif |
| **DataNotFoundException** | Data tidak ditemukan |
| **DuplicateDataException** | Data duplikat |
| **InvalidImportException** | File import tidak valid |
| **BackupFailedException** | Backup gagal |

## 14.2 Exception Structure

```php
<?php

namespace App\Exceptions;

use RuntimeException;

class ScheduleConflictException extends RuntimeException
{
    public function __construct(
        private readonly array $conflicts
    ) {
        parent::__construct('Jadwal bentrok terdeteksi');
    }

    public function getConflicts(): array
    {
        return $this->conflicts;
    }
}
```

## 14.3 Error Response

| Tipe | Response |
|---|---|
| **Web** | Redirect back dengan flash message |
| **API** | JSON response dengan error detail |
| **Validation** | Back ke form dengan error messages |

---

# 15. Logging Convention

## 15.1 Log Channels

| Channel | Digunakan Untuk |
|---|---|
| **daily** | Application log |
| **audit** | User activities |
| **security** | Security events |

## 15.2 Log Usage

| Event | Level | Channel |
|---|---|---|
| Create | INFO | audit |
| Update | INFO | audit |
| Delete | WARNING | audit |
| Login Success | INFO | security |
| Login Failed | WARNING | security |
| Permission Denied | WARNING | security |

## 15.3 Log Format

```php
Log::channel('audit')->info('Schedule created', [
    'user_id' => $user->id,
    'entity' => 'Schedule',
    'entity_id' => $schedule->id,
    'values' => $schedule->toArray(),
]);
```

---

# 16. Testing Convention

## 16.1 Test Types

| Tipe | Lokasi | Kegunaan |
|---|---|---|
| **Unit Test** | tests/Unit/ | Test individual class |
| **Feature Test** | tests/Feature/ | Test fitur lengkap |
| **Database Test** | tests/Feature/ | Test dengan database |

## 16.2 Test Naming

| Format | Contoh |
|---|---|
| **test_it_can_...** | test_it_can_create_schedule |
| **test_it_cannot_...** | test_it_cannot_create_schedule_without_validation |
| **test_..._requires_...** | test_store_request_requires_course_id |

## 16.3 Test Structure

```php
<?php

use Tests\TestCase;
use App\Models\User;
use App\Models\Schedule;

class ScheduleTest extends TestCase
{
    public function test_it_can_create_schedule(): void
    {
        // Arrange
        $user = User::factory()->admin()->create();
        $data = Schedule::factory()->raw();

        // Act
        $response = $this->actingAs($user)
            ->post(route('schedules.store'), $data);

        // Assert
        $response->assertRedirect();
        $this->assertDatabaseHas('schedules', $data);
    }
}
```

---

# 17. Code Style

## 17.1 PSR-12

| Aturan | Keterangan |
|---|---|
| **Indentation** | 4 spaces |
| **Line Length** | Max 120 characters |
| **Namespace** | One blank line after namespace |
| **Use Statements** | Alphabetical order |
| **Braces** | Opening brace on next line |
| **Visibility** | Always declare visibility |

## 17.2 Laravel Pint

| Aturan | Keterangan |
|---|---|
| **Run** | `./vendor/bin/pint` |
| **Config** | `.php-cs-fixer.php` |
| **CI/CD** | Jalankan sebelum commit |

## 17.3 PHPStan

| Aturan | Keterangan |
|---|---|
| **Level** | Level 8 |
| **Config** | `phpstan.neon` |
| **Run** | `./vendor/bin/phpstan analyse` |

## 17.4 PHPDoc

| Aturan | Keterangan |
|---|---|
| **Method** | Selalu gunakan PHPDoc |
| **Parameter** | Document semua parameter |
| **Return** | Document return type |
| **Example** | Contoh jika perlu |

## 17.5 Strict Types

| Aturan | Keterangan |
|---|---|
| **Declation** | `declare(strict_types=1);` |
| **Setiap File** | Wajib di setiap PHP file |

---

# 18. Git Convention

## 18.1 Branch Strategy

| Branch | Kegunaan |
|---|---|
| **main** | Production branch |
| **develop** | Development branch |
| **feature/** | Feature branches |
| **bugfix/** | Bug fix branches |
| **hotfix/** | Hot fix branches |
| **release/** | Release preparation |

## 18.2 Branch Naming

| Tipe | Format | Contoh |
|---|---|---|
| **Feature** | feature/{ticket}-{description} | feature/AS-001-add-schedule |
| **Bugfix** | bugfix/{ticket}-{description} | bugfix/AS-023-fix-conflict |
| **Hotfix** | hotfix/{ticket}-{description} | hotfix/AS-045-fix-security |

## 18.3 Commit Message

| Format | Contoh |
|---|---|
| **type(scope): description** | feat(schedule): add conflict detection |
| **type(scope): description** | fix(room): correct status update |
| **type(scope): description** | docs(readme): update installation guide |
| **type(scope): description** | test(schedule): add unit tests |

## 18.4 Commit Types

| Type | Deskripsi |
|---|---|
| **feat** | New feature |
| **fix** | Bug fix |
| **docs** | Documentation |
| **style** | Formatting |
| **refactor** | Code refactor |
| **test** | Adding tests |
| **chore** | Maintenance |

---

# 19. Development Rules

## 19.1 WAJIB DIPATUHI

| No | Aturan | Keterangan |
|---|---|---|
| 1 | **Controller max 150 baris** | Jika lebih, pindah ke Service |
| 2 | **Business Logic hanya di Service** | Tidak boleh di Controller |
| 3 | **Repository tidak boleh ada Business Logic** | Hanya data access |
| 4 | **Tidak boleh Query Builder di Controller** | Gunakan Repository |
| 5 | **Tidak boleh Validasi di Blade** | Gunakan FormRequest |
| 6 | **Gunakan Dependency Injection** | Gunakan Interface |
| 7 | **Gunakan Interface** | Untuk semua Repository & Service |
| 8 | **Gunakan SOLID** | Prinsip SOLID |
| 9 | **Gunakan DRY** | Jangan duplikasi kode |
| 10 | **Gunakan KISS** | Jangan kompleks |
| 11 | **Gunakan Clean Code** | Kode bersih dan terbaca |
| 12 | **Gunakan Type Hinting** | Untuk semua parameter dan return |
| 13 | **Gunakan strict_types** | Di setiap PHP file |
| 14 | **Gunakan PHPDoc** | Untuk semua method |
| 15 | **Gunakan FormRequest** | Untuk validasi |
| 16 | **Gunakan Policy** | Untuk authorization |
| 17 | **Gunakan Event** | Untuk decoupling |
| 18 | **Gunakan Queue** | Untuk proses berat |
| 19 | **Gunakan Cache** | Untuk data yang sering diakses |
| 20 | **Gunakan Logging** | Untuk audit trail |

## 19.2 LARAVEL BEST PRACTICE

| No | Aturan | Keterangan |
|---|---|---|
| 1 | **Gunakan Eloquent** | Jangan raw query kecuali perlu |
| 2 | **Gunakan Route Resource** | Untuk CRUD routes |
| 3 | **Gunakan Route Group** | Untuk grouping routes |
| 4 | **Gunakan Route Model Binding** | Untuk auto-resolve model |
| 5 | **Gunakan API Resources** | Untuk JSON response |
| 6 | **Gunakan Blade Components** | Untuk reusable UI |
| 7 | **Gunakan Service Provider** | Untuk binding interface |
| 8 | **Gunakan Config** | Untuk konfigurasi |
| 9 | **Gunakan Env** | Untuk environment variables |
| 10 | **Gunakan Migration** | Untuk schema changes |

## 19.3 CLEAN ARCHITECTURE

| Layer | Aturan |
|---|---|
| **Presentation** | Hanya untuk UI rendering |
| **Application** | Hanya untuk request handling |
| **Domain** | Hanya untuk business logic |
| **Infrastructure** | Hanya untuk external services |
| **Persistence** | Hanya untuk data access |

---

# 20. Recommended Packages

## 20.1 Authentication & Authorization

| Package | Kegunaan | Install |
|---|---|---|
| **Laravel Breeze** | Simple authentication scaffolding | `composer require laravel/breeze --dev` |
| **Spatie Permission** | Role & permission management | `composer require spatie/laravel-permission` |

## 20.2 Development Tools

| Package | Kegunaan | Install |
|---|---|---|
| **Laravel Debugbar** | Debugging toolbar | `composer require barryvdh/laravel-debugbar --dev` |
| **Laravel Pint** | Code style fixer | `composer require laravel/pint --dev` |
| **Laravel IDE Helper** | IDE autocompletion | `composer require barryvdh/laravel-ide-helper --dev` |
| **PHPStan** | Static analysis | `composer require larastan/larastan --dev` |

## 20.3 Logging & Activity

| Package | Kegunaan | Install |
|---|---|---|
| **Laravel Activitylog** | Activity logging | `composer require spatie/laravel-activitylog` |

## 20.4 Export & Import

| Package | Kegunaan | Install |
|---|---|---|
| **Barryvdh DomPDF** | PDF generation | `composer require barryvdh/laravel-dompdf` |
| **Maatwebsite Excel** | Excel import/export | `composer require maatwebsite/excel` |

## 20.5 Testing

| Package | Kegunaan | Install |
|---|---|---|
| **PestPHP** | Testing framework | `composer require pestphp/pest --dev` |
| **Laravel Dusk** | Browser testing | `composer require laravel/dusk --dev` |

## 20.6 Performance

| Package | Kegunaan | Install |
|---|---|---|
| **Laravel Telescope** | Debugging & monitoring | `composer require laravel/telescope --dev` |

## 20.7 Utility

| Package | Kegunaan | Install |
|---|---|---|
| **Spatie Laravel Collection** | Collection macros | `composer require spatie/laravel-collection-macros` |
| **Intervention Image** | Image manipulation | `composer require intervention/image` |

---

# 21. Development Checklist

## 21.1 Before Development

| No | Checklist |
|---|---|
| 1 | □ Pull latest develop branch |
| 2 | □ Create feature branch |
| 3 | □ Run `composer install` |
| 4 | □ Run `npm install` |
| 5 | □ Run `php artisan migrate` |
| 6 | □ Run `php artisan db:seed` |

## 21.2 During Development

| No | Checklist |
|---|---|
| 1 | □ Ikuti naming convention |
| 2 | □ Buat FormRequest untuk validasi |
| 3 | □ Buat Service untuk business logic |
| 4 | □ Buat Repository untuk data access |
| 5 | □ Buat Policy untuk authorization |
| 6 | □ Gunakan Dependency Injection |
| 7 | □ Gunakan type hinting |
| 8 | □ Gunakan strict_types |
| 9 | □ Tulis PHPDoc untuk method |
| 10 | □ Gunakan Event untuk decoupling |

## 21.3 Before Commit

| No | Checklist |
|---|---|
| 1 | □ Jalankan `./vendor/bin/pint` |
| 2 | □ Jalankan `./vendor/bin/phpstan analyse` |
| 3 | □ Jalankan test: `php artisan test` |
| 4 | □ Review kode sendiri |
| 5 | □ Cek naming convention |
| 6 | □ Cek SOLID compliance |
| 7 | □ Cek DRY compliance |
| 8 | □ Cek Clean Architecture compliance |

## 21.4 Before Merge

| No | Checklist |
|---|---|
| 1 | □ Semua test passing |
| 2 | □ Tidak ada PHPStan errors |
| 3 | □ Code review approved |
| 4 | □ Documentation updated |
| 5 | □ Database migration tested |
| 6 | □ No merge conflicts |
| 7 | □ Branch up to date dengan develop |

---

# 22. Architecture Compliance Checklist

## 22.1 Layer Compliance

| Layer | Checklist |
|---|---|
| **Presentation** | □ Hanya untuk UI rendering<br>□ Tidak ada business logic<br>□ Menggunakan Blade Components |
| **Application** | □ Hanya untuk request handling<br>□ Menggunakan FormRequest<br>□ Menggunakan Policy |
| **Domain** | □ Hanya untuk business logic<br>□ Tidak ada Framework dependency<br>□ Menggunakan Interface |
| **Infrastructure** | □ Hanya untuk external services<br>□ Mengimplementasi Interface<br>□ Async processing |
| **Persistence** | □ Hanya untuk data access<br>□ Menggunakan Repository<br>□ Tidak ada business logic |

## 22.2 Pattern Compliance

| Pattern | Checklist |
|---|---|
| **Repository Pattern** | □ Setiap entity punya Repository<br>□ Interface tersedia<br>□ DI digunakan |
| **Service Layer** | □ Business logic di Service<br>□ Controller tidak punya business logic<br>□ Service bisa di-reuse |
| **Event-Driven** | □ Domain events tersedia<br>□ Listeners terpisah<br>□ Decoupled |
| **FormRequest** | □ Setiap form punya FormRequest<br>□ Validasi di FormRequest<br>□ Authorization di FormRequest |
| **Policy** | □ Setiap entity punya Policy<br>□ Authorization logic terpisah<br>□ Digunakan di Controller |

## 22.3 Code Quality

| Aspek | Checklist |
|---|---|
| **SOLID** | □ Single Responsibility<br>□ Open-Closed<br>□ Liskov Substitution<br>□ Interface Segregation<br>□ Dependency Inversion |
| **Clean Code** | □ Meaningful names<br>□ Small functions<br>□ No duplication<br>□ Clear structure |
| **Type Safety** | □ Strict types<br>□ Type hinting<br>□ Return types |

---

# 23. Traceability Matrix

## 23.1 Module - Component Mapping

| Module | Controller | Service | Repository | Model | Blade | Route |
|---|---|---|---|---|---|---|
| Dashboard | DashboardController | DashboardService | - | - | dashboard/* | /dashboard |
| Auth | LoginController | AuthService | UserRepository | User | auth/* | /login, /logout |
| Academic | ScheduleController | ScheduleService | ScheduleRepository | Schedule | academic/* | /schedules/* |
| Calendar | CalendarController | CalendarService | AcademicCalendarRepository | AcademicCalendar | calendar/* | /calendar/* |
| Exam | ExamController | ExamService | ExamScheduleRepository | ExamSchedule | exam/* | /exams/* |
| Lecturer | LecturerScheduleController | LecturerScheduleService | LecturerRepository | Lecturer | lecturer/* | /lecturer-schedule/* |
| Student | StudentScheduleController | StudentScheduleService | StudentRepository | Student | student/* | /student-schedule/* |
| Course | CourseController | CourseService | CourseRepository | Course | course/* | /courses/* |
| Room | RoomController | RoomService | RoomRepository | Room | room/* | /rooms/* |
| Room Status | RoomStatusController | RoomStatusService | RoomRepository | Room | room-status/* | /room-status/* |
| Announcement | AnnouncementController | AnnouncementService | AnnouncementRepository | Announcement | announcement/* | /announcements/* |
| Notification | NotificationController | NotificationService | NotificationRepository | Notification | notification/* | /notifications/* |
| Reporting | ReportingController | ReportingService | - | - | reporting/* | /reports/* |
| Settings | SettingsController | SettingsService | SystemSettingRepository | SystemSetting | settings/* | /settings/* |
| Profile | ProfileController | - | UserRepository | User | profile/* | /profile/* |

## 23.2 Module - FR Traceability

| Module | FR |
|---|---|
| Dashboard | FR-001 s.d. FR-011 |
| Auth | FR-118, FR-119 |
| Academic | FR-012 s.d. FR-025 |
| Calendar | FR-026 s.d. FR-034 |
| Exam | FR-035 s.d. FR-042 |
| Lecturer | FR-043 s.d. FR-050 |
| Student | FR-051 s.d. FR-057 |
| Course | FR-058 s.d. FR-065 |
| Room | FR-066 s.d. FR-075 |
| Room Status | FR-076 s.d. FR-081 |
| Announcement | FR-082 s.d. FR-089 |
| Notification | FR-090 s.d. FR-094 |
| Reporting | FR-095 s.d. FR-103 |
| Settings | FR-110 s.d. FR-117 |

---

# 24. Development Rules Summary

## 24.1 Aturan Utama

| No | Aturan | Prioritas |
|---|---|---|
| 1 | **Controller maksimal 150 baris** | WAJIB |
| 2 | **Business Logic hanya di Service** | WAJIB |
| 3 | **Repository tidak boleh ada Business Logic** | WAJIB |
| 4 | **Tidak boleh Query Builder di Controller** | WAJIB |
| 5 | **Tidak boleh Validasi di Blade** | WAJIB |
| 6 | **Gunakan Dependency Injection** | WAJIB |
| 7 | **Gunakan Interface** | WAJIB |
| 8 | **Gunakan FormRequest** | WAJIB |
| 9 | **Gunakan Policy** | WAJIB |
| 10 | **Gunakan Event** | WAJIB |

## 24.2 Code Quality

| No | Aturan | Prioritas |
|---|---|---|
| 1 | **Gunakan PSR-12** | WAJIB |
| 2 | **Gunakan Laravel Pint** | WAJIB |
| 3 | **Gunakan PHPStan Level 8** | WAJIB |
| 4 | **Gunakan strict_types** | WAJIB |
| 5 | **Gunakan PHPDoc** | WAJIB |
| 6 | **Gunakan type hinting** | WAJIB |

## 24.3 Architecture

| No | Aturan | Prioritas |
|---|---|---|
| 1 | **Ikuti Clean Architecture** | WAJIB |
| 2 | **Gunakan Repository Pattern** | WAJIB |
| 3 | **Gunakan Service Layer** | WAJIB |
| 4 | **Ikuti SOLID Principle** | WAJIB |
| 5 | **Ikuti DRY Principle** | WAJIB |
| 6 | **Ikuti KISS Principle** | WAJIB |

## 24.4 Laravel Best Practice

| No | Aturan | Prioritas |
|---|---|---|
| 1 | **Gunakan Eloquent** | WAJIB |
| 2 | **Gunakan Route Resource** | WAJIB |
| 3 | **Gunakan Route Group** | WAJIB |
| 4 | **Gunakan Blade Components** | WAJIB |
| 5 | **Gunakan Service Provider** | WAJIB |
| 6 | **Gunakan Config** | WAJIB |

---

# 25. Ringkasan

## 25.1 Statistik Standards

| Aspek | Detail |
|---|---|
| **Total Rules** | 40+ aturan |
| **Total Convention** | 15+ konvensi |
| **Total Checklist Item** | 50+ item |
| **Coding Standard** | PSR-12 |
| **Static Analysis** | PHPStan Level 8 |
| **Testing Framework** | PestPHP |
| **Code Style** | Laravel Pint |

## 25.2 Compliance Matrix

| Aspek | Status |
|---|---|
| **Clean Architecture** | ✅ Wajib |
| **Repository Pattern** | ✅ Wajib |
| **Service Layer** | ✅ Wajib |
| **SOLID Principle** | ✅ Wajib |
| **FormRequest Validation** | ✅ Wajib |
| **Policy Authorization** | ✅ Wajib |
| **Type Hinting** | ✅ Wajib |
| **Strict Types** | ✅ Wajib |
| **PHPDoc** | ✅ Wajib |
| **Laravel Pint** | ✅ Wajib |
| **PHPStan** | ✅ Wajib |

---

# 26. Referensi Dokumen

| No | Dokumen | Versi |
|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 |
| 3 | user-stories.md | 1.0 |
| 4 | use-case-specification.md | 1.0 |
| 5 | activity-flow-specification.md | 1.0 |
| 6 | sequence-diagram-specification.md | 1.0 |
| 7 | domain-model-class-specification.md | 1.0 |
| 8 | database-requirement-analysis.md | 1.0 |
| 9 | entity-relationship-diagram-specification.md | 1.0 |
| 10 | physical-database-schema.md | 1.0 |
| 11 | laravel-software-architecture-blueprint.md | 1.0 |

---

# 27. Change Log

| Tanggal | Versi | Deskripsi | Kategori |
|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial Development Standards | Pembuatan |

---

# 28. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim Arsitek | Initial Laravel Project Structure & Development Standards | Final |

---

*Dokumen ini merupakan aturan resmi yang WAJIB dipatuhi selama proses pengembangan.*

*Dokumen ini menggunakan Laravel 13, Clean Architecture, SOLID Principle, Repository Pattern, dan Laravel Best Practice.*