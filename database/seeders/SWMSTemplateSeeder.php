<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SWMSTemplate;

class SWMSTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SWMSTemplate::create([
            'created_by' => 1,
            'swms_template_id' => 'SWMST001',
            'title' => 'Hazard Identification and Risk Assessment (HRA)',
            'description' => 'Comprehensive SWMS template for electrical work based on HRA guidelines',
            'template_structure' => json_encode([
                [
                    "id" => "field_0",
                    "text" => "SWMS Details",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_1",
                    "question_text" => "Contractor Name",
                    "type" => "short_text",
                    "is_numbered" => true,
                    "number" => "1",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_2",
                    "question_text" => "Contractor Address",
                    "type" => "long_text",
                    "is_numbered" => true,
                    "number" => "2",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_3",
                    "question_text" => "Client Name",
                    "type" => "short_text",
                    "is_numbered" => true,
                    "number" => "3",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_4",
                    "question_text" => "Project Name",
                    "type" => "short_text",
                    "is_numbered" => true,
                    "number" => "4",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_5",
                    "question_text" => "Section",
                    "type" => "short_text",
                    "is_numbered" => true,
                    "number" => "5",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_6",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_7",
                    "text" => "Dates and Responsibility",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_8",
                    "question_text" => "Issue Date",
                    "type" => "date",
                    "is_numbered" => true,
                    "number" => "6",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_9",
                    "question_text" => "Electrical Site Supervisor",
                    "type" => "short_text",
                    "is_numbered" => true,
                    "number" => "7",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_10",
                    "question_text" => "Prepared by",
                    "type" => "short_text",
                    "is_numbered" => true,
                    "number" => "8",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_11",
                    "question_text" => "Revision date",
                    "type" => "date",
                    "is_numbered" => true,
                    "number" => "9",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_12",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_13",
                    "text" => "Job Details",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_14",
                    "question_text" => "Job stage description",
                    "type" => "long_text",
                    "is_numbered" => true,
                    "number" => "10",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_15",
                    "question_text" => "Start date",
                    "type" => "date",
                    "is_numbered" => true,
                    "number" => "11",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_16",
                    "question_text" => "Risk Level (1 = High, 2 = Medium, 3 = Low)",
                    "type" => "dropdown",
                    "options" => ["1", "2", "3"],
                    "is_numbered" => true,
                    "number" => "12",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_17",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_18",
                    "text" => "Job Analysis",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_19",
                    "question_text" => "Job task / activity",
                    "type" => "long_text",
                    "is_numbered" => true,
                    "number" => "13",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_20",
                    "question_text" => "Hazard and Risk",
                    "type" => "long_text",
                    "is_numbered" => true,
                    "number" => "14",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_21",
                    "question_text" => "Control Measures / Applicable SWMS",
                    "type" => "long_text",
                    "is_numbered" => true,
                    "number" => "15",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_22",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_23",
                    "text" => "Safety Checklist",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_24",
                    "question_text" => "Authority has been given to proceed with works",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "16",
                    "group_with_last" => false
                ],
                [
                    "id" => "field_25",
                    "question_text" => "Location of nearest first aid kit is known",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "17",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_26",
                    "question_text" => "Safety equipment check completed",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "18",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_27",
                    "question_text" => "Test equipment check completed",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "19",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_28",
                    "question_text" => "Hand tools and power tools check completed",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "20",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_29",
                    "question_text" => "Ladders checked",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "21",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_30",
                    "question_text" => "Electrical leads and tools tagged and connected to RCD",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "22",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_31",
                    "question_text" => "Weather conditions considered (wet, sun, wind, temp., dust, noise)",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "23",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_32",
                    "question_text" => "WHS and electrical legislation, Codes of Practice, Australian Standards and client specifications reviewed",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "24",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_33",
                    "question_text" => "Clean-up and rubbish disposal plan in place",
                    "type" => "checkbox",
                    "is_numbered" => true,
                    "number" => "25",
                    "group_with_last" => true
                ],
                [
                    "id" => "field_34",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_35",
                    "text" => "Additional Notes",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_36",
                    "question_text" => "Any additional notes or comments",
                    "type" => "long_text",
                    "is_numbered" => true,
                    "number" => "26",
                    "group_with_last" => false
                ]
            ])
        ]);

        SWMSTemplate::create([
            'created_by' => 1,
            'swms_template_id' => 'SWMST002',
            'title' => 'Appendix 17 – Safe Work Method Statement – Electrical Testing',
            'description' => 'SWMS template matching the Electrical Testing document',
            'template_structure' => json_encode([
                [
                    "id" => "field_1",
                    "question_text" => "What measures are in place to ensure compliance with the SWMS?",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_2",
                    "question_text" => "Person responsible for reviewing SWMS control measures:",
                    "type" => "short_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_3",
                    "question_text" => "Date SWMS received by reviewer:",
                    "type" => "date",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_4",
                    "question_text" => "How will the SWMS control measures be reviewed?",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_5",
                    "question_text" => "Review date:",
                    "type" => "date",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_6",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_8",
                    "text" => "What are the tasks involved?",
                    "type" => "heading",
                    "is_numbered" => true,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_12",
                    "text" => "Conduct / confirm workplace risk assessment HRA and secure area",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_9",
                    "text" => "What are the hazards and risks?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_13",
                    "text" => "Electric shock",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_10",
                    "text" => "What are the control measures?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_14",
                    "text" => "Test before you touch\nIdentify tasks and appoint competent personnel for work\n• Qualified licensed electrician\n• Instructed persons under supervision\nInspect the work area and identify potential hazards Identify and review available SWMSs and SWPs\nConfirm suitability of work processes and record additional measures",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_15",
                    "question_text" => "Comments",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_16a",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                // Task Step 2 (repeat the structure)
                [
                    "id" => "field_18",
                    "text" => "What are the tasks involved?",
                    "type" => "heading",
                    "is_numbered" => true,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_19",
                    "text" => "Plan and ensure coordination of activities",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_20",
                    "text" => "What are the hazards and risks?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_21",
                    "text" => "Unscheduled disruptions to others Lack of coordination",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_22",
                    "text" => "What are the control measures?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_23",
                    "text" => "Consult person/s with management control Consult with workers and other trades in the area\nNotify those potentially affected by power disruption",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_24",
                    "question_text" => "Comments",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_25a",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                // Continue with additional task steps...
                [
                    "id" => "field_26",
                    "text" => "What are the tasks involved?",
                    "type" => "heading",
                    "is_numbered" => true,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_27",
                    "text" => "Is a Safety Observer required?",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_28",
                    "text" => "What are the hazards and risks?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_29",
                    "text" => "N/A",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_30",
                    "text" => "What are the control measures?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_31",
                    "text" => "Not required if no serious level of risk exposure",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_32",
                    "question_text" => "Comments",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_33a",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],

                // Task Step 4
                [
                    "id" => "field_34",
                    "text" => "What are the tasks involved?",
                    "type" => "heading",
                    "is_numbered" => true,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_35",
                    "text" => "Safety Observer instruction (if required)",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_36",
                    "text" => "What are the hazards and risks?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_37",
                    "text" => "Unresponsive",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_38",
                    "text" => "What are the control measures?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_39",
                    "text" => "Ensure Safety Observer is competent and trained in electrical rescue and cardio-pulmonary resuscitation (CPR) – current in last 12 months\nInstruct Safety Observer regarding:\n• Planned work process\n• Emergency Procedures\n• Isolation point/s\n• Focus on the role of observing",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_40",
                    "question_text" => "Comments",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_41a",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],

                // Task Step 5
                [
                    "id" => "field_42",
                    "text" => "What are the tasks involved?",
                    "type" => "heading",
                    "is_numbered" => true,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_43",
                    "text" => "Select tools, test equipment and PPE",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_44",
                    "text" => "What are the hazards and risks?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_45",
                    "text" => "Cuts, abrasions and shocks",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_46",
                    "text" => "What are the control measures?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_47",
                    "text" => "Well maintained, suitably rated, checked and tested Rated for the application and calibrated (if applicable) Used properly",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_48",
                    "question_text" => "Comments",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_49a",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],

                // Task Steps 6-18 follow the same structure
                // ... (Task Steps 6-18 would be added here, following the same pattern)

                // Task Step 18 (last step)
                [
                    "id" => "field_138",
                    "text" => "What are the tasks involved?",
                    "type" => "heading",
                    "is_numbered" => true,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_139",
                    "text" => "Retain record for Supervisor / Electrical Office",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_140",
                    "text" => "What are the hazards and risks?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_141",
                    "text" => "N/A",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_142",
                    "text" => "What are the control measures?",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_143",
                    "text" => "Retain if the SWMS is revised or a Risk Assessment was prepared Return to Supervisor / Office for ongoing review and improvement",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_144",
                    "question_text" => "Comments",
                    "type" => "long_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_145a",
                    "type" => "line_separator",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                // Worker consultation section
                [
                    "id" => "field_279",
                    "text" => "Worker consultation, instruction, training, toolbox talks, review, acceptance record:",
                    "type" => "heading",
                    "is_numbered" => false,
                    "group_with_last" => false
                ],
                [
                    "id" => "field_280",
                    "text" => "Only persons who have completed the signoff are authorised to work on the relevant tasks covered by this document.",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_281",
                    "text" => "NOTE: Work must be performed in accordance with this E-SWMS, any Risk Assessment prepared in relation to this work and any relevant Safe Work Procedures.",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_282",
                    "text" => "Work on or near energised electrical installations or services is high risk construction work.",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_283",
                    "text" => "This SWMS must be accessible for inspection until the energised electrical work to which this SWMS relates is completed. If the SWMS is revised, all versions should be kept.",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_284",
                    "text" => "If a notifiable incident occurs in relation to the high risk construction work in this SWMS, the SWMS must be kept for at least 2 years from the date of the notifiable incident.",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_285",
                    "text" => "I, the undersigned, acknowledge, understand and accept that:",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
                [
                    "id" => "field_286",
                    "text" => "1. the WHS Policy, relevant Risk Assessments, SWMSs and SWPs for this task have been reviewed, explained and are clearly understood by me,\n2. I shall only carry out work for which I am equipped and competent and advised my supervisor of any individual needs,\n3. I will comply with all relevant Risk Control Measures, otherwise work must stop immediately,\n4. I will be vigilant regarding hazards and the suitability of the identified Risk Control Measures, and\n5. I understand that I am authorised and expected to safely stop work and immediately notify my supervisor if a task carries an unacceptable level of risk.",
                    "type" => "paragraph_text",
                    "is_numbered" => false,
                    "group_with_last" => true
                ],
            ])
        ]);
    }
}