<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
        <style>
            @page {
                size: A4;
                margin: 53px 0 25px 0;
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            html, body {
                width: 100%;
                height: 100%;
                font-family: 'Sakkal Majalla', 'Traditional Arabic', 'Segoe UI', Arial, sans-serif;
                font-size: 22px;
                font-weight: bold;
                line-height: 1.8;
            }
            
            body {
                background-image: url("{{ $watermarkDataUri }}");
                background-repeat: repeat;
                background-position: 0 0;
                background-size: 400px 300px;
                position: relative;
            }

            .pdf-content {
                position: relative;
                z-index: 1;
                margin: 3rem 0 0;
                padding: 20px;
            }
            
            .page-section {
                position: relative;
                width: 100%;
                min-height: calc(100vh - 100px);
                background-image: url("{{ $watermarkDataUri }}");
                background-repeat: repeat;
                background-position: 0 0;
                background-size: 400px 300px;
                padding: 20px;
            }
            
            .page-section .content {
                position: relative;
                z-index: 1;
            }

            .subject {
                text-align: left;
                font-weight: bold;
                margin-bottom: 30px;
                padding-bottom: 10px;
            }
            
            article {
                text-align: right;
                position: relative;
                z-index: 1;
            }
            
            section {
                text-align: justify;
            }
        </style>
    </head>
    <body>
        <div class="pdf-content">
            <div class="subject">
                 الموضوع: توضيح فرق الخطابات الرسمية وغير  توضيح فرق الخطابات الرسمية وغير الرسميةالرسمية توضيح فرق الخطابات الرسمية وغير الرسمية
            </div>
        </div>
        
        <div class="page-section">
            <div class="content">
                <article>
                    <section>
                        تستخدم الخطابات الرسمية لغة رسمية ودقيقة وتلتزم بأسلوب مهذب وتنظيم محدد، مثل: المراسلات الحكومية أو التقديم للوظائف، وتحتوي على هيكل محدد يشمل التاريخ والتحية الرسمية والنص الرئيسي. 

أما الخطابات غير الرسمية فتكون أكثر مرونة ولغة غير رسمية، وتستخدم في التواصل الشخصي والاجتماعي مثل الرسائل إلى الأصدقاء أو العائلة، وغالبًا ما تكون أقل تنظيمًا في البنية. 

باختصار، الفرق الرئيسي يكمن في الأسلوب والمحتوى والهيكل بين السياقات المهنية والشخصية.
                    </section>
                </article>
            </div>
        </div>
        
        <div class="page-section">
            <div class="content">
                <article>
                    <section>
                        تستخدم الخطابات الرسمية لغة رسمية ودقيقة وتلتزم بأسلوب مهذب وتنظيم محدد، مثل: المراسلات الحكومية أو التقديم للوظائف، وتحتوي على هيكل محدد يشمل التاريخ والتحية الرسمية والنص الرئيسي. 

أما الخطابات غير الرسمية فتكون أكثر مرونة ولغة غير رسمية، وتستخدم في التواصل الشخصي والاجتماعي مثل الرسائل إلى الأصدقاء أو العائلة، وغالبًا ما تكون أقل تنظيمًا في البنية. 

باختصار، الفرق الرئيسي يكمن في الأسلوب والمحتوى والهيكل بين السياقات المهنية والشخصية.
                    </section>
                </article>
            </div>
        </div>
        
        <div class="page-section">
            <div class="content">
                <article>
                    <section>
                        تستخدم الخطابات الرسمية لغة رسمية ودقيقة وتلتزم بأسلوب مهذب وتنظيم محدد، مثل: المراسلات الحكومية أو التقديم للوظائف، وتحتوي على هيكل محدد يشمل التاريخ والتحية الرسمية والنص الرئيسي. 

أما الخطابات غير الرسمية فتكون أكثر مرونة ولغة غير رسمية، وتستخدم في التواصل الشخصي والاجتماعي مثل الرسائل إلى الأصدقاء أو العائلة، وغالبًا ما تكون أقل تنظيمًا في البنية. 

باختصار، الفرق الرئيسي يكمن في الأسلوب والمحتوى والهيكل بين السياقات المهنية والشخصية.
                    </section>
                </article>
            </div>
        </div>

        <div class="page-section">
            <div class="content">
                <article>
                    <section>
                        تستخدم الخطابات الرسمية لغة رسمية ودقيقة وتلتزم بأسلوب مهذب وتنظيم محدد، مثل: المراسلات الحكومية أو التقديم للوظائف، وتحتوي على هيكل محدد يشمل التاريخ والتحية الرسمية والنص الرئيسي. 

أما الخطابات غير الرسمية فتكون أكثر مرونة ولغة غير رسمية، وتستخدم في التواصل الشخصي والاجتماعي مثل الرسائل إلى الأصدقاء أو العائلة، وغالبًا ما تكون أقل تنظيمًا في البنية. 

باختصار، الفرق الرئيسي يكمن في الأسلوب والمحتوى والهيكل بين السياقات المهنية والشخصية.
                    </section>
                </article>
            </div>
        </div>
    </body>
</html>

