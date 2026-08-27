<?php
declare(strict_types=1);

/**
 * Word catalog + guide library seed data.
 *
 * The word list is a small, author-written starter set for development —
 * see docs/FEATURES.md for the plan to replace it with a properly licensed
 * list before launch. Definitions here are written from scratch, not lifted
 * from any dictionary API or book.
 */

use App\Core\Db;

$words = [
    // headword, ipa, pos, def_en, def_bn, example, synonyms, band, task_tag, exclusive, freq
    ['ubiquitous', '/juːˈbɪkwɪtəs/', 'adjective', 'present, appearing, or found everywhere', 'সর্বত্র বিদ্যমান', 'Smartphones have become ubiquitous in modern life.', ['omnipresent', 'universal', 'pervasive'], 8, 'task2', false, 100],
    ['meticulous', '/mɪˈtɪkjʊləs/', 'adjective', 'showing great attention to detail; very careful and precise', 'অতি সতর্ক ও নিখুঁত', 'She kept meticulous records of every transaction.', ['careful', 'thorough', 'precise'], 7, 'task2', false, 101],
    ['unprecedented', '/ʌnˈpresɪdentɪd/', 'adjective', 'never done or known before', 'অভূতপূর্ব', 'The pandemic caused unprecedented disruption to global trade.', ['unparalleled', 'novel', 'unmatched'], 8, 'task2', false, 102],
    ['tenuous', '/ˈtenjuəs/', 'adjective', 'very weak or slight; barely sufficient', 'ক্ষীণ, দুর্বল', 'The link between the two events is tenuous at best.', ['weak', 'flimsy', 'shaky'], 8, 'task2', false, 103],
    ['exacerbate', '/ɪɡˈzæsəbeɪt/', 'verb', 'to make a problem or situation worse', 'আরও খারাপ করা', 'Poor drainage exacerbated the flooding in the city.', ['worsen', 'aggravate', 'intensify'], 8, 'task2', false, 104],
    ['ambiguous', '/æmˈbɪɡjuəs/', 'adjective', 'open to more than one interpretation; not clear', 'দ্ব্যর্থবোধক, অস্পষ্ট', 'The instructions were ambiguous and confused the students.', ['unclear', 'vague', 'equivocal'], 7, 'task2', false, 105],
    ['feasible', '/ˈfiːzəbl/', 'adjective', 'possible to do easily or conveniently', 'সম্ভবপর, কার্যকর', 'It is not economically feasible to build the bridge here.', ['viable', 'practicable', 'achievable'], 6, 'task1', false, 106],
    ['arbitrary', '/ˈɑːbɪtrəri/', 'adjective', 'based on random choice rather than reason or system', 'খামখেয়ালি, স্বেচ্ছাচারী', 'The fine seemed arbitrary and unrelated to the offence.', ['random', 'capricious', 'unsystematic'], 7, 'task2', false, 107],
    ['coherent', '/kəʊˈhɪərənt/', 'adjective', 'logical and consistent; easy to follow', 'সুসংগত, যুক্তিসঙ্গত', 'The essay lacked a coherent structure.', ['logical', 'consistent', 'clear'], 7, 'task2', false, 108],
    ['plausible', '/ˈplɔːzəbl/', 'adjective', 'seeming reasonable or probable', 'বিশ্বাসযোগ্য, যুক্তিসংগত', 'She gave a plausible explanation for the delay.', ['credible', 'believable', 'reasonable'], 7, 'task2', false, 109],
    ['pragmatic', '/præɡˈmætɪk/', 'adjective', 'dealing with things sensibly and realistically', 'বাস্তববাদী', 'The government took a pragmatic approach to the crisis.', ['practical', 'realistic', 'sensible'], 7, 'task2', false, 110],
    ['redundant', '/rɪˈdʌndənt/', 'adjective', 'not or no longer needed; superfluous', 'অপ্রয়োজনীয়, বাহুল্য', 'Several words in the sentence were redundant.', ['superfluous', 'unnecessary', 'surplus'], 7, 'general', false, 111],
    ['robust', '/rəʊˈbʌst/', 'adjective', 'strong and healthy; not easily broken or damaged', 'মজবুত, দৃঢ়', 'The economy showed robust growth despite global uncertainty.', ['sturdy', 'strong', 'resilient'], 6, 'task1', false, 112],
    ['substantial', '/səbˈstænʃl/', 'adjective', 'of considerable importance, size, or worth', 'যথেষ্ট, উল্লেখযোগ্য', 'There has been a substantial increase in tuition fees.', ['considerable', 'significant', 'sizeable'], 6, 'task1', false, 113],
    ['versatile', '/ˈvɜːsətaɪl/', 'adjective', 'able to adapt or be adapted to many functions', 'বহুমুখী, বহুমুখী প্রতিভাসম্পন্ন', 'Bamboo is a remarkably versatile building material.', ['adaptable', 'flexible', 'multi-purpose'], 6, 'general', false, 114],
    ['alleviate', '/əˈliːvieɪt/', 'verb', 'to make suffering or a problem less severe', 'লাঘব করা, উপশম করা', 'The new policy aims to alleviate poverty in rural areas.', ['ease', 'relieve', 'reduce'], 7, 'task2', false, 115],
    ['comprehensive', '/ˌkɒmprɪˈhensɪv/', 'adjective', 'complete and including everything necessary', 'ব্যাপক, পূর্ণাঙ্গ', 'The report provides a comprehensive overview of the market.', ['thorough', 'extensive', 'complete'], 6, 'task1', false, 116],
    ['controversial', '/ˌkɒntrəˈvɜːʃl/', 'adjective', 'giving rise to public disagreement', 'বিতর্কিত', 'The proposal to raise taxes proved highly controversial.', ['contentious', 'disputed', 'divisive'], 6, 'task2', false, 117],
    ['detrimental', '/ˌdetrɪˈmentl/', 'adjective', 'tending to cause harm', 'ক্ষতিকর', 'Smoking is well known to be detrimental to health.', ['harmful', 'damaging', 'adverse'], 7, 'task2', false, 118],
    ['empirical', '/ɪmˈpɪrɪkl/', 'adjective', 'based on observation or experience rather than theory', 'অভিজ্ঞতালব্ধ, প্রায়োগিক', 'The claim is not supported by empirical evidence.', ['experiential', 'observed', 'factual'], 8, 'task2', false, 119],
    ['inevitable', '/ɪnˈevɪtəbl/', 'adjective', 'certain to happen; unavoidable', 'অনিবার্য', 'Some economists see a recession as inevitable.', ['unavoidable', 'certain', 'inescapable'], 6, 'task2', false, 120],
    ['innovative', '/ˈɪnəveɪtɪv/', 'adjective', 'featuring new methods; advanced and original', 'উদ্ভাবনী', 'The company is known for its innovative products.', ['original', 'inventive', 'pioneering'], 6, 'general', false, 121],
    ['integral', '/ˈɪntɪɡrəl/', 'adjective', 'necessary to make a whole complete; essential', 'অবিচ্ছেদ্য, অপরিহার্য', 'Trust is integral to any successful relationship.', ['essential', 'fundamental', 'intrinsic'], 7, 'task2', false, 122],
    ['prevalent', '/ˈprevələnt/', 'adjective', 'widespread in a particular area or at a particular time', 'ব্যাপক, প্রচলিত', 'Obesity is increasingly prevalent among children.', ['widespread', 'common', 'rife'], 7, 'task1', false, 123],
    ['sustainable', '/səˈsteɪnəbl/', 'adjective', 'able to be maintained at a certain level without depleting resources', 'টেকসই', 'The city is investing in sustainable transport systems.', ['viable', 'renewable', 'enduring'], 6, 'task2', false, 124],
    ['viable', '/ˈvaɪəbl/', 'adjective', 'capable of working successfully; feasible', 'সম্ভাব্য, কার্যকর', 'Solar power is now a viable alternative to fossil fuels.', ['feasible', 'workable', 'practicable'], 6, 'task2', false, 125],
    ['adverse', '/ˈædvɜːs/', 'adjective', 'preventing success or development; harmful; unfavourable', 'প্রতিকূল', 'The drug can have adverse side effects.', ['unfavourable', 'negative', 'harmful'], 7, 'task1', false, 126],
    ['conducive', '/kənˈdjuːsɪv/', 'adjective', 'making a certain situation or outcome likely', 'সহায়ক, অনুকূল', 'A quiet room is conducive to studying.', ['favourable', 'helpful', 'supportive'], 7, 'task2', false, 127],
    ['discrepancy', '/dɪˈskrepənsi/', 'noun', 'a difference between things that should be the same', 'গরমিল, অসঙ্গতি', 'There is a discrepancy between the two reports.', ['inconsistency', 'disparity', 'mismatch'], 8, 'task1', false, 128],
    ['hinder', '/ˈhɪndə/', 'verb', 'to create difficulty for someone, resulting in delay or obstruction', 'বাধা দেওয়া', 'Heavy rain hindered the rescue operation.', ['obstruct', 'impede', 'hamper'], 7, 'task2', false, 129],
    ['mitigate', '/ˈmɪtɪɡeɪt/', 'verb', 'to make something less severe or serious', 'প্রশমিত করা', 'Governments must act to mitigate climate change.', ['reduce', 'alleviate', 'lessen'], 8, 'task2', false, 130],
    // ── Exclusive reward-pool words, by band ──
    ['anomaly', '/əˈnɒməli/', 'noun', 'something that deviates from what is standard or expected', 'ব্যতিক্রম, অস্বাভাবিকতা', 'The data point was dismissed as a statistical anomaly.', ['irregularity', 'deviation', 'oddity'], 6, 'task1', true, 200],
    ['catalyst', '/ˈkætəlɪst/', 'noun', 'a person or thing that precipitates an event or change', 'অনুঘটক', 'The reform acted as a catalyst for economic growth.', ['trigger', 'spur', 'impetus'], 6, 'task2', true, 201],
    ['diligent', '/ˈdɪlɪdʒənt/', 'adjective', "having or showing care in one's work or duties", 'পরিশ্রমী, অধ্যবসায়ী', 'Diligent students review their notes every day.', ['hardworking', 'industrious', 'conscientious'], 6, 'general', true, 202],
    ['juxtapose', '/ˈdʒʌkstəpəʊz/', 'verb', 'to place things side by side for comparative effect', 'পাশাপাশি স্থাপন করা', 'The exhibit juxtaposes old photographs with modern art.', ['contrast', 'compare', 'place together'], 7, 'task1', true, 203],
    ['nuanced', '/ˈnjuːɑːnst/', 'adjective', 'characterized by subtle shades of meaning or expression', 'সূক্ষ্ম পার্থক্যযুক্ত', 'The essay offers a nuanced view of immigration policy.', ['subtle', 'refined', 'delicate'], 7, 'task2', true, 204],
    ['paradigm', '/ˈpærədaɪm/', 'noun', 'a typical example or pattern of something; a model', 'আদর্শ কাঠামো, দৃষ্টান্ত', 'The internet created a new paradigm for communication.', ['model', 'framework', 'archetype'], 7, 'task2', true, 205],
    ['quintessential', '/ˌkwɪntɪˈsenʃl/', 'adjective', 'representing the most perfect or typical example of a quality', 'সর্বসারভূত, আদর্শ প্রতীক', 'Tea is the quintessential British drink.', ['archetypal', 'classic', 'ideal'], 8, 'general', true, 206],
    ['resilience', '/rɪˈzɪliəns/', 'noun', 'the capacity to recover quickly from difficulties', 'সহনশীলতা, স্থিতিস্থাপকতা', 'The community showed great resilience after the flood.', ['toughness', 'durability', 'hardiness'], 8, 'task2', true, 207],
    ['succinct', '/səkˈsɪŋkt/', 'adjective', 'briefly and clearly expressed', 'সংক্ষিপ্ত ও স্পষ্ট', 'She gave a succinct summary of the findings.', ['concise', 'brief', 'terse'], 8, 'task1', true, 208],
    ['ephemeral', '/ɪˈfemərəl/', 'adjective', 'lasting for a very short time', 'ক্ষণস্থায়ী', 'Fame on social media is often ephemeral.', ['fleeting', 'transient', 'short-lived'], 9, 'task2', true, 209],
    ['perspicacious', '/ˌpɜːspɪˈkeɪʃəs/', 'adjective', 'having keen insight or good judgement', 'তীক্ষ্ণবুদ্ধিসম্পন্ন', 'Her perspicacious analysis impressed the entire panel.', ['perceptive', 'insightful', 'astute'], 9, 'task2', true, 210],
    ['inscrutable', '/ɪnˈskruːtəbl/', 'adjective', 'impossible to understand or interpret', 'দুর্বোধ্য, রহস্যময়', 'His inscrutable expression gave nothing away.', ['enigmatic', 'unfathomable', 'mysterious'], 9, 'general', true, 211],
    // ── Batch 2: author-written, same rules as above ──
    ['facilitate', '/fəˈsɪlɪteɪt/', 'verb', 'to make an action or process easier', 'সহজতর করা', 'The new software facilitates faster communication between teams.', ['ease', 'simplify', 'enable'], 6, 'task2', false, 131],
    ['implement', '/ˈɪmplɪment/', 'verb', 'to put a plan or decision into effect', 'কার্যকর করা, বাস্তবায়ন করা', 'The council plans to implement the new recycling scheme next month.', ['execute', 'enact', 'carry out'], 6, 'task2', false, 132],
    ['attain', '/əˈteɪn/', 'verb', 'to succeed in achieving something, usually after effort', 'অর্জন করা', 'Few students attain a perfect score on their first attempt.', ['achieve', 'accomplish', 'reach'], 7, 'task1', false, 133],
    ['deteriorate', '/dɪˈtɪəriəreɪt/', 'verb', 'to become progressively worse', 'অবনতি হওয়া', 'Relations between the two countries began to deteriorate rapidly.', ['worsen', 'decline', 'degenerate'], 7, 'task2', false, 134],
    ['proliferate', '/prəˈlɪfəreɪt/', 'verb', 'to increase rapidly in number', 'দ্রুত বৃদ্ধি পাওয়া', 'Fast-food outlets have proliferated in the city over the past decade.', ['multiply', 'spread', 'increase'], 8, 'task2', false, 135],
    ['curtail', '/kɜːˈteɪl/', 'verb', 'to reduce or restrict something', 'সংক্ষিপ্ত করা, কমানো', 'The government was forced to curtail public spending.', ['reduce', 'restrict', 'cut back'], 7, 'task2', false, 136],
    ['bolster', '/ˈbəʊlstə/', 'verb', 'to support or strengthen something', 'শক্তিশালী করা, সমর্থন করা', "The report was written to bolster the company's public image.", ['strengthen', 'reinforce', 'support'], 7, 'task1', false, 137],
    ['undermine', '/ˌʌndəˈmaɪn/', 'verb', 'to weaken or damage something gradually', 'দুর্বল করা, ক্ষুণ্ণ করা', "Constant criticism can undermine a student's confidence.", ['weaken', 'erode', 'sabotage'], 7, 'task2', false, 138],
    ['corroborate', '/kəˈrɒbəreɪt/', 'verb', 'to confirm or give support to a statement or theory', 'সমর্থন করা, প্রমাণ দ্বারা সমর্থিত করা', "The witness's account corroborated what the police already suspected.", ['confirm', 'support', 'verify'], 8, 'general', false, 139],
    ['instigate', '/ˈɪnstɪɡeɪt/', 'verb', 'to bring about or initiate an action or event', 'সূচনা করা, উস্কানি দেওয়া', 'Local residents instigated a campaign against the new motorway.', ['initiate', 'provoke', 'trigger'], 8, 'task2', false, 140],
    ['eradicate', '/ɪˈrædɪkeɪt/', 'verb', 'to destroy or eliminate something completely', 'সম্পূর্ণরূপে নির্মূল করা', 'Vaccination programmes have helped eradicate several deadly diseases.', ['eliminate', 'abolish', 'wipe out'], 7, 'task2', false, 141],
    ['augment', '/ɔːɡˈment/', 'verb', 'to make something greater by adding to it', 'বৃদ্ধি করা, সংযোজন করা', 'Farmers often augment their income with seasonal tourism work.', ['increase', 'boost', 'supplement'], 8, 'task1', false, 142],
    ['circumvent', '/ˌsɜːkəmˈvent/', 'verb', 'to find a way around an obstacle or rule', 'কৌশলে এড়িয়ে যাওয়া', 'Some companies use loopholes to circumvent environmental regulations.', ['evade', 'bypass', 'avoid'], 8, 'task2', false, 143],
    ['discern', '/dɪˈsɜːn/', 'verb', 'to perceive or recognise something, often with difficulty', 'উপলব্ধি করা, বুঝতে পারা', 'It was hard to discern any real difference between the two proposals.', ['perceive', 'recognise', 'distinguish'], 8, 'general', false, 144],
    ['exemplify', '/ɪɡˈzemplɪfaɪ/', 'verb', 'to be a typical example of something', 'উদাহরণস্বরূপ প্রমাণ করা', "This design choice serves to exemplify the architect's minimalist style.", ['illustrate', 'typify', 'epitomise'], 7, 'general', false, 145],
    ['subsequent', '/ˈsʌbsɪkwənt/', 'adjective', 'coming after something in time; following', 'পরবর্তী', 'The initial trial was successful, and subsequent tests confirmed the result.', ['following', 'later', 'ensuing'], 6, 'general', false, 146],
    ['inherent', '/ɪnˈhɪərənt/', 'adjective', 'existing as a natural or essential part of something', 'সহজাত, অন্তর্নিহিত', 'There is an inherent risk in any form of investment.', ['intrinsic', 'innate', 'built-in'], 7, 'task2', false, 147],
    ['holistic', '/həʊˈlɪstɪk/', 'adjective', 'dealing with or treating the whole of something, not just parts', 'সামগ্রিক', 'The school takes a holistic approach to student wellbeing.', ['comprehensive', 'integrated', 'whole'], 7, 'general', false, 148],
    ['rigorous', '/ˈrɪɡərəs/', 'adjective', 'extremely thorough, exhaustive, or accurate', 'কঠোর, নিখুঁত', 'Candidates must pass a rigorous selection process.', ['thorough', 'strict', 'meticulous'], 7, 'task1', false, 149],
    ['staggering', '/ˈstæɡərɪŋ/', 'adjective', 'so great as to be astonishing or hard to believe', 'বিস্ময়কর, চমকপ্রদ', 'The company posted a staggering rise in profits last year.', ['astonishing', 'striking', 'remarkable'], 7, 'task1', false, 150],
    ['profound', '/prəˈfaʊnd/', 'adjective', 'very great or intense; showing deep insight', 'গভীর, প্রগাঢ়', 'The invention had a profound effect on how people communicate.', ['deep', 'intense', 'far-reaching'], 7, 'task2', false, 151],
    ['discernible', '/dɪˈsɜːnəbl/', 'adjective', 'able to be perceived or recognised', 'লক্ষণীয়, স্পষ্ট', 'There was a discernible change in her attitude after the meeting.', ['noticeable', 'perceptible', 'apparent'], 8, 'general', false, 152],
    ['cumulative', '/ˈkjuːmjələtɪv/', 'adjective', 'increasing by successive additions', 'ক্রমবর্ধমান, সঞ্চিত', 'The cumulative effect of small daily habits can be huge over a year.', ['accumulated', 'combined', 'growing'], 7, 'task2', false, 153],
    ['indispensable', '/ˌɪndɪˈspensəbl/', 'adjective', 'absolutely necessary; too important to be without', 'অপরিহার্য', 'Clean water is indispensable to public health.', ['essential', 'vital', 'crucial'], 7, 'task2', false, 154],
    ['tangible', '/ˈtændʒəbl/', 'adjective', 'clear and definite; able to be perceived clearly', 'স্পর্শযোগ্য, বাস্তব', 'The new policy has produced tangible improvements in air quality.', ['concrete', 'real', 'measurable'], 7, 'task1', false, 155],
    ['contentious', '/kənˈtenʃəs/', 'adjective', 'likely to cause disagreement', 'বিতর্কমূলক', 'Immigration remains a contentious topic in many countries.', ['controversial', 'disputed', 'divisive'], 7, 'task2', false, 156],
    ['counterproductive', '/ˌkaʊntəprəˈdʌktɪv/', 'adjective', 'having the opposite of the intended effect', 'পাল্টা ফলদায়ক, বিপরীত ফল দেয় এমন', 'Punishing small mistakes too harshly can be counterproductive.', ['self-defeating', 'unproductive', 'futile'], 7, 'task2', false, 157],
    ['pertinent', '/ˈpɜːtɪnənt/', 'adjective', 'relevant or applicable to a particular matter', 'প্রাসঙ্গিক', 'She raised a pertinent question during the discussion.', ['relevant', 'applicable', 'apt'], 7, 'general', false, 158],
    ['rampant', '/ˈræmpənt/', 'adjective', 'flourishing or spreading unchecked', 'অনিয়ন্ত্রিতভাবে ছড়িয়ে পড়া', 'Corruption was rampant in the construction industry.', ['widespread', 'unchecked', 'uncontrolled'], 8, 'task2', false, 159],
    ['multifaceted', '/ˌmʌltiˈfæsɪtɪd/', 'adjective', 'having many different aspects or features', 'বহুমাত্রিক', 'Poverty is a multifaceted problem with no single solution.', ['complex', 'many-sided', 'varied'], 8, 'task2', false, 160],
    ['paramount', '/ˈpærəmaʊnt/', 'adjective', 'more important than anything else; supreme', 'সর্বোচ্চ গুরুত্বপূর্ণ', 'Passenger safety is of paramount importance to the airline.', ['foremost', 'supreme', 'chief'], 8, 'task2', false, 161],
    ['formidable', '/ˈfɔːmɪdəbl/', 'adjective', 'inspiring fear or respect through being impressively large or powerful', 'শক্তিশালী, ভীতিজনক', 'The team faced a formidable opponent in the final.', ['daunting', 'powerful', 'intimidating'], 8, 'general', false, 162],
    ['lucrative', '/ˈluːkrətɪv/', 'adjective', 'producing a great deal of profit', 'লাভজনক', 'Tourism has become a lucrative industry for the region.', ['profitable', 'rewarding', 'remunerative'], 7, 'task1', false, 163],
    ['precarious', '/prɪˈkeəriəs/', 'adjective', 'not securely held or in position; dangerously likely to fail', 'অনিশ্চিত, বিপজ্জনক', 'Many freelance workers live with a precarious income.', ['unstable', 'insecure', 'uncertain'], 8, 'task2', false, 164],
    ['dwindling', '/ˈdwɪndlɪŋ/', 'adjective', 'diminishing gradually in size, amount, or strength', 'ক্রমহ্রাসমান', 'Fishermen are struggling with dwindling stocks in the region.', ['decreasing', 'shrinking', 'declining'], 7, 'task1', false, 165],
    // ── Exclusive reward-pool words, batch 2 ──
    ['equanimity', '/ˌiːkwəˈnɪməti/', 'noun', 'mental calmness and composure, especially in difficult situations', 'মানসিক প্রশান্তি, স্থিরতা', 'She responded to the criticism with remarkable equanimity.', ['composure', 'calmness', 'poise'], 9, 'general', true, 212],
    ['cognizant', '/ˈkɒɡnɪzənt/', 'adjective', 'having knowledge or awareness of something', 'সচেতন, অবগত', 'Employers must be cognizant of the risks involved in the new process.', ['aware', 'conscious', 'mindful'], 8, 'general', true, 213],
    ['vicissitude', '/vɪˈsɪsɪtjuːd/', 'noun', 'a change of circumstances, typically unwelcome', 'ভাগ্যের পরিবর্তন, উত্থান-পতন', 'The novel follows the vicissitudes of a family across three generations.', ['fluctuation', 'upheaval', 'change of fortune'], 9, 'general', true, 214],
    ['obfuscate', '/ˈɒbfʌskeɪt/', 'verb', 'to deliberately make something unclear or difficult to understand', 'অস্পষ্ট করা, বিভ্রান্ত করা', 'Officials were accused of using technical jargon to obfuscate the real issue.', ['obscure', 'confuse', 'cloud'], 9, 'task2', true, 215],
    ['sagacious', '/səˈɡeɪʃəs/', 'adjective', 'having or showing keen judgement and wisdom', 'বিচক্ষণ, প্রজ্ঞাবান', "The company's founder was known for his sagacious business decisions.", ['wise', 'shrewd', 'judicious'], 9, 'general', true, 216],
    ['ostensible', '/ɒˈstensəbl/', 'adjective', 'stated or appearing to be true, but not necessarily so', 'আপাত, বাহ্যিক', 'The ostensible reason for the delay was bad weather.', ['apparent', 'seeming', 'professed'], 8, 'task2', true, 217],
    ['capitulate', '/kəˈpɪtjʊleɪt/', 'verb', "to cease resistance and accept an opponent's demands", 'আত্মসমর্পণ করা', "After weeks of protest, the company finally capitulated to the workers' demands.", ['surrender', 'yield', 'submit'], 8, 'task2', true, 218],
    ['exigency', '/ˈeksɪdʒənsi/', 'noun', 'an urgent need or demand', 'জরুরি প্রয়োজন', 'The exigency of the situation forced factories to change production overnight.', ['urgent need', 'necessity', 'emergency'], 9, 'task1', true, 219],
    ['proclivity', '/prəˈklɪvəti/', 'noun', 'a natural tendency to behave in a particular way', 'স্বাভাবিক প্রবণতা', 'He has a proclivity for taking unnecessary risks.', ['tendency', 'inclination', 'propensity'], 9, 'general', true, 220],
    ['equivocate', '/ɪˈkwɪvəkeɪt/', 'verb', 'to use ambiguous language to avoid giving a direct answer', 'দ্ব্যর্থবোধকভাবে কথা বলা, এড়িয়ে যাওয়া', 'The minister equivocated when asked directly about the budget cuts.', ['hedge', 'dodge', 'prevaricate'], 9, 'task2', true, 221],
    // ── Batch 3: author-written, topic-clustered (environment, tech, education,
    // health, law, urbanisation, economy, culture, media, psychology, general
    // academic) — same rules: original wording throughout, no dictionary lifted. ──
    ['deplete', '/dɪˈpliːt/', 'verb', 'to use up the supply of something', 'নিঃশেষ করা', 'Overfishing has severely depleted stocks in the North Atlantic.', ['exhaust', 'drain', 'use up'], 7, 'task2', false, 166],
    ['renewable', '/rɪˈnjuːəbl/', 'adjective', 'not depleted when used, such as an energy source', 'নবায়নযোগ্য', 'Renewable energy sources include wind and solar power.', ['sustainable', 'replenishable', 'inexhaustible'], 6, 'task2', false, 167],
    ['contaminate', '/kənˈtæmɪneɪt/', 'verb', 'to pollute or make impure', 'দূষিত করা', 'Industrial waste can contaminate local water supplies.', ['pollute', 'taint', 'poison'], 6, 'task1', false, 168],
    ['emission', '/ɪˈmɪʃn/', 'noun', 'a substance discharged into the air', 'নির্গমন', 'The new law aims to cut carbon emissions by half.', ['discharge', 'release', 'output'], 6, 'task2', false, 169],
    ['degradation', '/ˌdeɡrəˈdeɪʃn/', 'noun', 'the process of being made worse in quality', 'অবক্ষয়', 'Deforestation is a major cause of environmental degradation.', ['deterioration', 'decline', 'erosion'], 7, 'task2', false, 170],
    ['biodiversity', '/ˌbaɪəʊdaɪˈvɜːsəti/', 'noun', 'the variety of plant and animal life in an area', 'জীববৈচিত্র্য', 'Rainforests contain an extraordinary level of biodiversity.', ['ecological variety', 'species diversity', 'wildlife diversity'], 7, 'task2', false, 171],
    ['habitat', '/ˈhæbɪtæt/', 'noun', 'the natural environment of an organism', 'বাসস্থান, আবাসস্থল', 'Coastal development is destroying the habitat of many bird species.', ['environment', 'ecosystem', 'territory'], 6, 'general', false, 172],
    ['conservation', '/ˌkɒnsəˈveɪʃn/', 'noun', 'the protection of the natural environment', 'সংরক্ষণ', 'The charity funds conservation projects across Southeast Asia.', ['preservation', 'protection', 'safeguarding'], 6, 'general', false, 173],
    ['offset', '/ˈɒfset/', 'verb', 'to counteract something by having an equal and opposite effect', 'পূরণ করা, প্রতিসাম্য বজায় রাখা', 'Companies can offset their carbon footprint by planting trees.', ['counterbalance', 'compensate for', 'neutralise'], 7, 'task2', false, 174],
    ['erosion', '/ɪˈrəʊʒn/', 'noun', 'the gradual wearing away of land by natural forces', 'ক্ষয়', 'Coastal erosion has claimed several metres of beach in the last decade.', ['wearing away', 'attrition', 'degradation'], 7, 'task1', false, 175],
    ['digitise', '/ˈdɪdʒɪtaɪz/', 'verb', 'to convert into digital form', 'ডিজিটাল রূপে রূপান্তর করা', 'The library has digitised thousands of historical manuscripts.', ['computerise', 'digitalise', 'convert'], 6, 'general', false, 176],
    ['obsolete', '/ˈɒbsəliːt/', 'adjective', 'no longer produced or used; outdated', 'অপ্রচলিত, সেকেলে', 'Many older technologies became obsolete within a few years.', ['outdated', 'outmoded', 'defunct'], 6, 'task2', false, 177],
    ['automate', '/ˈɔːtəmeɪt/', 'verb', 'to convert a process to be operated by machines', 'স্বয়ংক্রিয় করা', 'The factory has automated most of its production line.', ['mechanise', 'computerise', 'streamline'], 6, 'task2', false, 178],
    ['algorithm', '/ˈælɡərɪðəm/', 'noun', 'a process or set of rules followed in calculations', 'অ্যালগরিদম, গণনার নিয়মাবলী', 'Search engines rank pages using a complex algorithm.', ['formula', 'procedure', 'method'], 7, 'general', false, 179],
    ['encrypt', '/ɪnˈkrɪpt/', 'verb', 'to convert information into a code to prevent unauthorised access', 'সংকেতায়ন করা', 'Banks encrypt all customer data to prevent fraud.', ['encode', 'scramble', 'cipher'], 7, 'general', false, 180],
    ['glitch', '/ɡlɪtʃ/', 'noun', 'a sudden, usually temporary malfunction', 'ত্রুটি, গোলযোগ', 'A software glitch delayed the flight departures for hours.', ['malfunction', 'fault', 'bug'], 6, 'general', false, 181],
    ['interface', '/ˈɪntəfeɪs/', 'noun', 'a point where two systems meet and interact', 'সংযোগস্থল', 'The app has a simple, intuitive user interface.', ['connection point', 'interaction point', 'gateway'], 6, 'general', false, 182],
    ['streamline', '/ˈstriːmlaɪn/', 'verb', 'to make a process more efficient by simplifying it', 'সহজ ও কার্যকর করা', 'The new system streamlines the entire application process.', ['simplify', 'optimise', 'rationalise'], 7, 'task2', false, 183],
    ['bandwidth', '/ˈbændwɪdθ/', 'noun', 'the capacity for data transfer of an electronic system', 'ব্যান্ডউইথ, তথ্য স্থানান্তর ক্ষমতা', 'Video calls consume far more bandwidth than text messages.', ['data capacity', 'transmission capacity', 'throughput'], 7, 'general', false, 184],
    ['malfunction', '/ˌmælˈfʌŋkʃn/', 'verb', 'to fail to function normally', 'ত্রুটিপূর্ণ হওয়া, বিকল হওয়া', 'The alarm system malfunctioned during the storm.', ['break down', 'fail', 'misfire'], 6, 'general', false, 185],
    ['curriculum', '/kəˈrɪkjələm/', 'noun', 'the subjects comprising a course of study', 'পাঠ্যক্রম', 'Schools are revising the curriculum to include more digital skills.', ['syllabus', 'course of study', 'programme'], 6, 'general', false, 186],
    ['pedagogy', '/ˈpedəɡɒdʒi/', 'noun', 'the method and practice of teaching', 'শিক্ষণবিদ্যা', 'The university encourages a more student-centred pedagogy.', ['teaching method', 'instruction', 'education theory'], 8, 'general', true, 222],
    ['literacy', '/ˈlɪtərəsi/', 'noun', 'the ability to read and write', 'সাক্ষরতা', 'Improving literacy rates remains a national priority.', ['reading and writing ability', 'competence', 'proficiency'], 6, 'general', false, 187],
    ['aptitude', '/ˈæptɪtjuːd/', 'noun', 'a natural ability to do something', 'সহজাত দক্ষতা, যোগ্যতা', 'She showed a strong aptitude for mathematics from an early age.', ['talent', 'ability', 'flair'], 7, 'general', false, 188],
    ['cognitive', '/ˈkɒɡnətɪv/', 'adjective', 'relating to mental processes of understanding', 'জ্ঞানীয়, বোধগম্যতা সংক্রান্ত', "Reading regularly can improve a child's cognitive development.", ['mental', 'intellectual', 'perceptual'], 7, 'general', false, 189],
    ['rote', '/rəʊt/', 'noun', 'mechanical repetition, especially for memorisation', 'যান্ত্রিক মুখস্থবিদ্যা', 'Rote learning alone rarely leads to genuine understanding.', ['mechanical repetition', 'memorisation', 'drilling'], 7, 'general', false, 190],
    ['scholarly', '/ˈskɒləli/', 'adjective', 'relating to serious academic study', 'পাণ্ডিত্যপূর্ণ, বিদ্বত্তাপূর্ণ', 'The book offers a scholarly analysis of medieval trade routes.', ['academic', 'erudite', 'learned'], 7, 'general', false, 191],
    ['matriculate', '/məˈtrɪkjuleɪt/', 'verb', 'to enrol at a college or university', 'বিশ্ববিদ্যালয়ে ভর্তি হওয়া', 'Thousands of students matriculate at the university each autumn.', ['enrol', 'register', 'be admitted'], 8, 'general', true, 223],
    ['autonomy', '/ɔːˈtɒnəmi/', 'noun', 'the right or condition of self-government; independence', 'স্বায়ত্তশাসন, স্বাধীনতা', 'Giving students more autonomy over their learning boosts motivation.', ['independence', 'self-governance', 'freedom'], 7, 'general', false, 192],
    ['discipline', '/ˈdɪsəplɪn/', 'noun', 'a branch of knowledge; also, training to obey rules', 'শৃঙ্খলা; জ্ঞানশাখা', 'Economics is a discipline that blends theory with real-world data.', ['field of study', 'subject', 'branch of knowledge'], 6, 'general', false, 193],
    ['sedentary', '/ˈsedntri/', 'adjective', 'characterised by much sitting and little exercise', 'নিষ্ক্রিয়, আসনভিত্তিক', 'A sedentary lifestyle is linked to a higher risk of heart disease.', ['inactive', 'immobile', 'desk-bound'], 7, 'task2', false, 194],
    ['malnutrition', '/ˌmælnjuːˈtrɪʃn/', 'noun', 'lack of proper nutrition', 'অপুষ্টি', 'Malnutrition remains a serious problem in several rural regions.', ['undernourishment', 'poor nutrition', 'malnourishment'], 6, 'task2', false, 195],
    ['chronic', '/ˈkrɒnɪk/', 'adjective', 'persisting for a long time or constantly recurring', 'দীর্ঘস্থায়ী, পুরাতন', 'Chronic stress can weaken the immune system over time.', ['persistent', 'long-lasting', 'recurring'], 7, 'task2', false, 196],
    ['epidemic', '/ˌepɪˈdemɪk/', 'noun', 'a widespread occurrence of a disease', 'মহামারী', 'Obesity has been described as a modern epidemic.', ['outbreak', 'widespread occurrence', 'plague'], 6, 'task2', false, 197],
    ['immune', '/ɪˈmjuːn/', 'adjective', 'resistant to a particular infection or disease', 'রোগ প্রতিরোধী', 'Regular exercise helps keep the immune system strong.', ['resistant', 'protected', 'unaffected'], 6, 'general', false, 198],
    ['ailment', '/ˈeɪlmənt/', 'noun', 'a minor illness', 'অসুখ, পীড়া', 'Many common ailments can be treated without seeing a doctor.', ['illness', 'sickness', 'malady'], 6, 'general', false, 199],
    ['therapeutic', '/ˌθerəˈpjuːtɪk/', 'adjective', 'relating to the treatment of disease; having healing properties', 'চিকিৎসাগত, আরোগ্যদায়ক', 'Gardening can have a genuinely therapeutic effect on mental health.', ['healing', 'curative', 'beneficial'], 7, 'general', false, 231],
    ['debilitating', '/dɪˈbɪlɪteɪtɪŋ/', 'adjective', 'causing weakness or a loss of strength', 'দুর্বলকারী', 'Arthritis can be a debilitating condition in later life.', ['weakening', 'incapacitating', 'crippling'], 8, 'task2', true, 224],
    ['physiological', '/ˌfɪziəˈlɒdʒɪkl/', 'adjective', 'relating to the normal functions of living organisms', 'শারীরবৃত্তীয়', 'Sleep deprivation has measurable physiological effects on the body.', ['bodily', 'biological', 'organic'], 8, 'general', true, 225],
    ['sanitation', '/ˌsænɪˈteɪʃn/', 'noun', 'conditions relating to public health, especially clean water and sewage', 'স্যানিটেশন, স্বাস্থ্যবিধান', 'Poor sanitation is a leading cause of disease in the region.', ['hygiene', 'waste management', 'public health measures'], 6, 'task2', false, 200],
    ['deter', '/dɪˈtɜː/', 'verb', 'to discourage someone from doing something through fear of consequences', 'নিবৃত্ত করা', 'Harsher penalties are unlikely to deter determined criminals.', ['discourage', 'dissuade', 'put off'], 7, 'task2', false, 201],
    ['litigation', '/ˌlɪtɪˈɡeɪʃn/', 'noun', 'the process of taking legal action', 'মামলা-মোকদ্দমা', 'The dispute eventually ended in lengthy litigation.', ['legal action', 'lawsuit', 'court proceedings'], 8, 'general', true, 226],
    ['culpable', '/ˈkʌlpəbl/', 'adjective', 'deserving blame', 'দোষী, অপরাধী', 'The report found the company culpable for the safety failure.', ['blameworthy', 'responsible', 'guilty'], 8, 'general', true, 227],
    ['incarcerate', '/ɪnˈkɑːsəreɪt/', 'verb', 'to imprison someone', 'কারাবন্দী করা', 'Non-violent offenders are often incarcerated alongside violent ones.', ['imprison', 'jail', 'detain'], 8, 'task2', true, 228],
    ['legislation', '/ˌledʒɪsˈleɪʃn/', 'noun', 'laws considered collectively', 'আইন, বিধিবিধান', 'New legislation was introduced to tackle cybercrime.', ['law', 'statute', 'regulation'], 6, 'task2', false, 202],
    ['jurisdiction', '/ˌdʒʊərɪsˈdɪkʃn/', 'noun', 'the official power to make legal decisions', 'এখতিয়ার, বিচারব্যবস্থার আওতা', "The case falls outside the court's jurisdiction.", ['authority', 'legal power', 'remit'], 8, 'general', true, 229],
    ['deterrent', '/dɪˈterənt/', 'noun', 'a thing that discourages an action', 'প্রতিরোধক', 'Prison sentences act as a deterrent for some, but not all, offenders.', ['discouragement', 'disincentive', 'obstacle'], 7, 'task2', false, 203],
    ['testimony', '/ˈtestɪməni/', 'noun', 'a formal statement given as evidence', 'সাক্ষ্য', 'The verdict relied heavily on eyewitness testimony.', ['evidence', 'statement', 'account'], 6, 'general', false, 204],
    ['congestion', '/kənˈdʒestʃən/', 'noun', 'overcrowding, especially of traffic', 'যানজট, ভিড়', 'Traffic congestion costs cities billions in lost productivity every year.', ['overcrowding', 'gridlock', 'jam'], 6, 'task1', false, 205],
    ['infrastructure', '/ˈɪnfrəstrʌktʃə/', 'noun', 'the basic physical systems of a country or organisation', 'অবকাঠামো', 'The government is investing heavily in transport infrastructure.', ['facilities', 'framework', 'foundation systems'], 6, 'task2', false, 206],
    ['sprawl', '/sprɔːl/', 'noun', 'the uncontrolled spread of urban development', 'অপরিকল্পিত সম্প্রসারণ', 'Urban sprawl has swallowed up much of the surrounding farmland.', ['uncontrolled expansion', 'spread', 'encroachment'], 7, 'task2', false, 207],
    ['gentrification', '/ˌdʒentrɪfɪˈkeɪʃn/', 'noun', 'the process of renovating a district so it appeals to wealthier residents', 'অভিজাতীকরণ', 'Gentrification has pushed many long-term residents out of the neighbourhood.', ['urban renewal', 'upscaling', 'redevelopment'], 8, 'task2', true, 230],
    ['commute', '/kəˈmjuːt/', 'verb', 'to travel regularly between home and work', 'নিয়মিত যাতায়াত করা', 'Many residents commute over an hour each way to the city centre.', ['travel to work', 'journey', 'shuttle'], 6, 'general', false, 208],
    ['amenity', '/əˈmiːnəti/', 'noun', 'a desirable or useful feature of a place', 'সুযোগ-সুবিধা', 'The new development offers residents easy access to every amenity they need.', ['facility', 'convenience', 'feature'], 6, 'general', false, 209],
    ['dwelling', '/ˈdwelɪŋ/', 'noun', 'a house or place of residence', 'বাসস্থান, আবাস', 'Rising costs have made suitable dwellings hard to find for young families.', ['residence', 'home', 'house'], 6, 'general', false, 210],
    ['municipal', '/mjuːˈnɪsɪpl/', 'adjective', 'relating to a town or its governing body', 'পৌর, পৌরসভা সংক্রান্ত', 'Municipal authorities are responsible for waste collection.', ['local government', 'civic', 'town'], 6, 'general', false, 211],
    ['inflation', '/ɪnˈfleɪʃn/', 'noun', 'a general rise in prices and fall in the purchasing value of money', 'মুদ্রাস্ফীতি', 'Rising inflation has eroded household savings over the past year.', ['price rise', 'currency devaluation', 'cost increase'], 6, 'task1', false, 212],
    ['subsidy', '/ˈsʌbsɪdi/', 'noun', 'money granted by government to help an industry', 'ভর্তুকি', 'Government subsidy programmes help farmers stay competitive.', ['grant', 'financial aid', 'support payment'], 6, 'task1', false, 213],
    ['recession', '/rɪˈseʃn/', 'noun', 'a period of temporary economic decline', 'মন্দা', 'The country entered a recession after two quarters of negative growth.', ['economic downturn', 'slump', 'decline'], 6, 'task1', false, 214],
    ['monopoly', '/məˈnɒpəli/', 'noun', 'exclusive control of a market by one supplier', 'একচেটিয়া অধিকার', 'The company held a near-monopoly on the domestic steel market.', ['exclusive control', 'market dominance', 'cartel'], 7, 'general', false, 215],
    ['entrepreneur', '/ˌɒntrəprəˈnɜː/', 'noun', 'a person who sets up businesses, taking on financial risk', 'উদ্যোক্তা', 'Young entrepreneurs are increasingly turning to online platforms to launch start-ups.', ['business founder', 'innovator', 'self-starter'], 6, 'general', false, 216],
    ['commodity', '/kəˈmɒdəti/', 'noun', 'a raw material or primary agricultural product that can be traded', 'পণ্য, বাণিজ্যদ্রব্য', 'Oil is a commodity that many economies still depend on heavily.', ['product', 'goods', 'tradeable item'], 7, 'task1', false, 217],
    ['diversify', '/daɪˈvɜːsɪfaɪ/', 'verb', 'to expand a business into a variety of products or markets', 'বৈচিত্র্যপূর্ণ করা', 'The firm chose to diversify into renewable energy after years in coal mining.', ['expand', 'branch out', 'broaden'], 7, 'task2', false, 218],
    ['outsource', '/ˈaʊtsɔːs/', 'verb', 'to obtain goods or services from an outside supplier', 'বহিঃস্থ উৎস থেকে সংগ্রহ করা', 'Many companies outsource their customer service to reduce costs.', ['contract out', 'subcontract', 'delegate externally'], 7, 'general', false, 219],
    ['deficit', '/ˈdefɪsɪt/', 'noun', 'the amount by which spending exceeds income', 'ঘাটতি', 'The national budget deficit widened sharply last year.', ['shortfall', 'shortage', 'gap'], 6, 'task1', false, 220],
    ['stagnant', '/ˈstæɡnənt/', 'adjective', 'showing no activity; not growing or developing', 'স্থবির', 'Wages have remained largely stagnant despite rising living costs.', ['unchanging', 'static', 'sluggish'], 7, 'task1', false, 232],
    ['homogenise', '/həˈmɒdʒənaɪz/', 'verb', 'to make uniform or similar', 'একরূপ করা', 'Critics argue that globalisation has homogenised popular culture worldwide.', ['standardise', 'unify', 'make uniform'], 8, 'task2', true, 233],
    ['assimilate', '/əˈsɪmɪleɪt/', 'verb', 'to absorb and integrate into a wider culture or group', 'আত্মীকরণ করা, মিশে যাওয়া', 'Immigrants often assimilate different customs while retaining their own traditions.', ['integrate', 'absorb', 'adapt'], 7, 'task2', false, 234],
    ['indigenous', '/ɪnˈdɪdʒənəs/', 'adjective', 'originating naturally in a particular place; native', 'আদিবাসী, স্থানীয়', "The reserve protects the region's indigenous plant species.", ['native', 'local', 'aboriginal'], 7, 'general', false, 235],
    ['heritage', '/ˈherɪtɪdʒ/', 'noun', "traditions and achievements that are part of a group's history", 'ঐতিহ্য', 'The old town was declared a UNESCO World Heritage Site.', ['tradition', 'legacy', 'cultural inheritance'], 6, 'general', false, 236],
    ['cosmopolitan', '/ˌkɒzməˈpɒlɪtən/', 'adjective', 'including people from many different countries; worldly', 'বিশ্বজনীন', 'London is famous for its cosmopolitan population and cuisine.', ['international', 'multicultural', 'worldly'], 7, 'general', false, 237],
    ['xenophobia', '/ˌzenəˈfəʊbiə/', 'noun', 'dislike of or prejudice against people from other countries', 'বিদেশি-বিদ্বেষ', 'Rising xenophobia has fuelled tension in several border regions.', ['prejudice against foreigners', 'intolerance', 'bigotry'], 8, 'task2', true, 238],
    ['globalisation', '/ˌɡləʊbəlaɪˈzeɪʃn/', 'noun', 'the process by which businesses and cultures become interconnected worldwide', 'বিশ্বায়ন', 'Globalisation has made it easier for small firms to reach international customers.', ['international integration', 'interconnection', 'worldwide expansion'], 6, 'task2', false, 239],
    ['diaspora', '/daɪˈæspərə/', 'noun', 'people who have spread from their original homeland', 'প্রবাসী জনগোষ্ঠী', 'The Bangladeshi diaspora sends billions of dollars home in remittances each year.', ['expatriate community', 'dispersed population', 'émigré community'], 8, 'general', true, 240],
    ['propaganda', '/ˌprɒpəˈɡændə/', 'noun', 'biased or misleading information used to promote a cause', 'প্রচারণা', 'The regime used propaganda to control public opinion.', ['misinformation', 'spin', 'indoctrination'], 7, 'general', false, 241],
    ['defamation', '/ˌdefəˈmeɪʃn/', 'noun', "the act of damaging a person's reputation through false statements", 'মানহানি', 'The newspaper faced a defamation lawsuit over the article.', ['libel', 'slander', 'character assassination'], 8, 'general', true, 242],
    ['censorship', '/ˈsensəʃɪp/', 'noun', 'the suppression of speech or public communication', 'সেন্সরশিপ, প্রকাশনিয়ন্ত্রণ', 'Strict censorship laws limit what journalists can report.', ['suppression', 'control', 'restriction'], 7, 'general', false, 243],
    ['credible', '/ˈkredəbl/', 'adjective', 'able to be believed; convincing', 'বিশ্বাসযোগ্য', 'The article failed to cite a single credible source.', ['believable', 'trustworthy', 'plausible'], 6, 'general', false, 244],
    ['sensationalism', '/senˈseɪʃənəlɪzəm/', 'noun', 'the use of exciting or shocking content to provoke interest', 'চাঞ্চল্যকর সংবাদ পরিবেশন', 'Some tabloids rely on sensationalism to boost sales.', ['exaggeration', 'hype', 'shock tactics'], 8, 'general', true, 245],
    ['disseminate', '/dɪˈsemɪneɪt/', 'verb', 'to spread information widely', 'ছড়িয়ে দেওয়া, প্রচার করা', 'Social media allows news to be disseminated within seconds.', ['spread', 'distribute', 'circulate'], 7, 'task2', false, 246],
    ['bias', '/ˈbaɪəs/', 'noun', 'inclination or prejudice for or against something', 'পক্ষপাত', 'Readers should be aware of potential bias in any single news source.', ['prejudice', 'partiality', 'slant'], 6, 'general', false, 247],
    ['mainstream', '/ˈmeɪnstriːm/', 'adjective', 'considered normal or conventional; widely accepted', 'মূলধারা', 'Ideas once considered radical have since entered the mainstream.', ['conventional', 'dominant', 'established'], 6, 'general', false, 248],
    ['innate', '/ɪˈneɪt/', 'adjective', 'inborn; natural rather than learned', 'সহজাত', 'Curiosity appears to be an innate trait in young children.', ['inborn', 'natural', 'instinctive'], 7, 'general', false, 249],
    ['subconscious', '/ˌsʌbˈkɒnʃəs/', 'adjective', 'part of the mind of which one is not fully aware', 'অবচেতন', 'Advertisers often try to influence the subconscious mind.', ['unconscious', 'latent', 'underlying'], 7, 'general', false, 250],
    ['empathy', '/ˈempəθi/', 'noun', 'the ability to understand and share the feelings of another', 'সহমর্মিতা', 'Good teachers show real empathy towards struggling students.', ['compassion', 'understanding', 'sympathy'], 6, 'general', false, 251],
    ['resent', '/rɪˈzent/', 'verb', 'to feel bitter or indignant about something', 'বিরক্তি বা ক্ষোভ পোষণ করা', 'Employees may resent being monitored too closely at work.', ['begrudge', 'be bitter about', 'dislike'], 6, 'general', false, 252],
    ['conform', '/kənˈfɔːm/', 'verb', 'to comply with rules, standards, or expectations', 'মেনে চলা, অনুরূপ হওয়া', 'Teenagers often feel pressure to conform to their peer group.', ['comply', 'adapt', 'follow'], 6, 'general', false, 253],
    ['impulsive', '/ɪmˈpʌlsɪv/', 'adjective', 'acting without forethought', 'আবেগপ্রবণ, হঠকারী', 'Impulsive spending is one of the biggest obstacles to saving money.', ['rash', 'spontaneous', 'hasty'], 7, 'general', false, 254],
    ['deprive', '/dɪˈpraɪv/', 'verb', 'to prevent someone from having or using something', 'বঞ্চিত করা', 'Long working hours can deprive people of time with their families.', ['deny', 'withhold from', 'strip of'], 6, 'general', false, 255],
    ['inhibit', '/ɪnˈhɪbɪt/', 'verb', 'to hinder, restrain, or prevent an action', 'বাধা দেওয়া, দমন করা', 'Fear of failure can inhibit creativity in the workplace.', ['restrain', 'hinder', 'suppress'], 7, 'task2', true, 256],
    ['rationalise', '/ˈræʃnəlaɪz/', 'verb', 'to justify an action with logical reasons', 'যৌক্তিকীকরণ করা', 'People often rationalise bad decisions after the fact.', ['justify', 'explain away', 'account for'], 8, 'general', true, 257],
    ['temperament', '/ˈtemprəmənt/', 'noun', "a person's nature, especially as it permanently affects behaviour", 'মেজাজ, স্বভাব', 'Every child is born with a slightly different temperament.', ['disposition', 'nature', 'character'], 7, 'general', true, 258],
    ['constitute', '/ˈkɒnstɪtjuːt/', 'verb', 'to be a part of a whole; to form or make up', 'গঠন করা', "Young people constitute nearly a third of the country's population.", ['make up', 'form', 'comprise'], 6, 'general', false, 259],
    ['derive', '/dɪˈraɪv/', 'verb', 'to obtain something from a specified source', 'উৎপন্ন করা, প্রাপ্ত করা', 'Much of the region\'s income is derived from tourism.', ['obtain', 'extract', 'draw'], 6, 'general', false, 260],
    ['denote', '/dɪˈnəʊt/', 'verb', 'to be a sign of; to indicate', 'নির্দেশ করা, বোঝানো', 'A red flag on the beach denotes dangerous swimming conditions.', ['signify', 'indicate', 'represent'], 7, 'general', false, 261],
    ['reconcile', '/ˈrekənsaɪl/', 'verb', 'to make compatible or consistent; to restore friendly relations', 'মিলন ঘটানো, সামঞ্জস্য বিধান করা', 'It can be difficult to reconcile family duties with a demanding career.', ['harmonise', 'balance', 'resolve'], 7, 'general', false, 262],
    ['presumably', '/prɪˈzjuːməbli/', 'adverb', 'used to convey that what is stated is likely true', 'সম্ভবত', 'Presumably, the delay was caused by the storm.', ['probably', 'likely', 'supposedly'], 6, 'general', false, 263],
    ['inadvertently', '/ˌɪnədˈvɜːtəntli/', 'adverb', 'without intention; accidentally', 'অনিচ্ছাকৃতভাবে', 'The email was inadvertently sent to the entire company.', ['accidentally', 'unintentionally', 'by mistake'], 7, 'general', false, 264],
    ['incentive', '/ɪnˈsentɪv/', 'noun', 'a thing that motivates someone to do something', 'প্রণোদনা', 'Tax incentives encourage businesses to invest in green technology.', ['motivation', 'inducement', 'encouragement'], 6, 'task2', false, 265],
    ['dissent', '/dɪˈsent/', 'noun', 'the holding or expression of opinions at variance with those commonly held', 'মতভেদ, ভিন্নমত', 'Public dissent grew as the new policy became clear.', ['disagreement', 'opposition', 'objection'], 7, 'general', true, 266],
    ['consensus', '/kənˈsensəs/', 'noun', 'general agreement', 'ঐকমত্য', 'Scientists have reached a broad consensus on the causes of climate change.', ['agreement', 'accord', 'unanimity'], 6, 'general', false, 267],
    ['delineate', '/dɪˈlɪnieɪt/', 'verb', 'to describe or portray something precisely', 'সুনির্দিষ্টভাবে বর্ণনা করা', "The contract clearly delineates each party's responsibilities.", ['define', 'outline', 'specify'], 8, 'general', true, 268],
    ['underpin', '/ˌʌndəˈpɪn/', 'verb', 'to support, justify, or form the basis for something', 'ভিত্তি হিসেবে কাজ করা, সমর্থন করা', 'Trust underpins every successful long-term partnership.', ['support', 'sustain', 'reinforce'], 7, 'general', true, 269],
    ['compelling', '/kəmˈpelɪŋ/', 'adjective', 'evoking interest or admiration in a powerful way', 'আকর্ষণীয়, প্রবল', 'The study presents compelling evidence for the theory.', ['convincing', 'persuasive', 'gripping'], 7, 'general', false, 270],
    ['discretion', '/dɪˈskreʃn/', 'noun', 'the freedom to decide what should be done in a situation', 'বিচক্ষণতা, বিবেচনা', 'Teachers are given some discretion in how they mark borderline answers.', ['judgement', 'latitude', 'prerogative'], 8, 'general', true, 271],
    ['stipulate', '/ˈstɪpjuleɪt/', 'verb', 'to demand or specify something as part of an agreement', 'শর্তারোপ করা', 'The contract stipulates that payment must be made within thirty days.', ['specify', 'require', 'demand'], 8, 'general', true, 272],
    ['preclude', '/prɪˈkluːd/', 'verb', 'to prevent something from happening; to make it impossible', 'প্রতিরোধ করা, বাধা দেওয়া', 'A lack of funding precludes any expansion this year.', ['prevent', 'rule out', 'exclude'], 9, 'general', true, 273],
    ['impede', '/ɪmˈpiːd/', 'verb', 'to delay or prevent something by obstructing it', 'বাধাগ্রস্ত করা', 'Heavy snowfall impeded emergency services across the region.', ['hinder', 'obstruct', 'hamper'], 7, 'general', false, 274],
    ['galvanise', '/ˈɡælvənaɪz/', 'verb', 'to shock or excite someone into taking action', 'উদ্দীপিত করা', 'The disaster galvanised the community into volunteering.', ['spur', 'stimulate', 'energise'], 8, 'general', true, 275],
    ['substantiate', '/səbˈstænʃieɪt/', 'verb', 'to provide evidence to support a claim', 'প্রমাণ দ্বারা সমর্থন করা', 'The report fails to substantiate its most serious allegations.', ['prove', 'verify', 'corroborate'], 8, 'general', true, 276],
    // ── Batch 4: free-tier Band 9 words. Every earlier Band 9 word had been
    // marked exclusive-only, which meant the free dictionary had nothing for a
    // Band-9 target learner to actually browse, and the dashboard's band
    // coverage chart couldn't even show a Band 9 row. These stay free on
    // purpose so Band 9 is a real, browsable part of the catalog, not only
    // something you might eventually win. ──
    ['anachronistic', '/əˌnækrəˈnɒnɪstɪk/', 'adjective', 'belonging to a period other than the one being portrayed; out of date', 'সময়ের সাথে বেমানান, সেকেলে', 'The old rotary phone in the film felt anachronistic in a modern office.', ['outdated', 'old-fashioned', 'out of place'], 9, 'general', false, 277],
    ['cacophony', '/kəˈkɒfəni/', 'noun', 'a harsh, discordant mixture of sounds', 'কর্কশ শব্দসমষ্টি', "The city's morning traffic creates a constant cacophony of horns.", ['dissonance', 'noise', 'discord'], 9, 'general', false, 278],
    ['deleterious', '/ˌdeləˈtɪəriəs/', 'adjective', 'causing harm or damage', 'ক্ষতিকর', 'Excessive screen time can have a deleterious effect on sleep quality.', ['harmful', 'damaging', 'injurious'], 9, 'task2', false, 279],
    ['ebullient', '/ɪˈbʌliənt/', 'adjective', 'cheerful and full of energy', 'উচ্ছ্বসিত, প্রাণবন্ত', 'The coach remained ebullient even after a difficult loss.', ['enthusiastic', 'exuberant', 'buoyant'], 9, 'general', false, 280],
    ['fastidious', '/fæˈstɪdiəs/', 'adjective', 'very attentive to detail; hard to please', 'খুঁতখুঁতে, অতি সতর্ক', 'The editor was fastidious about grammar and punctuation.', ['meticulous', 'particular', 'exacting'], 9, 'general', false, 281],
    ['garrulous', '/ˈɡærələs/', 'adjective', 'excessively talkative', 'বাচাল, বহুবাক', 'His garrulous uncle could talk for hours about nothing in particular.', ['talkative', 'chatty', 'verbose'], 9, 'general', false, 282],
    ['hegemony', '/hɪˈɡeməni/', 'noun', 'dominance of one group, state, or idea over others', 'আধিপত্য', 'Economists debate whether one currency can maintain global hegemony forever.', ['dominance', 'supremacy', 'control'], 9, 'general', false, 283],
    ['iconoclastic', '/aɪˌkɒnəˈklæstɪk/', 'adjective', 'attacking cherished beliefs or established institutions', 'প্রথাবিরোধী', "The artist's iconoclastic approach challenged traditional definitions of beauty.", ['unconventional', 'rebellious', 'nonconformist'], 9, 'general', false, 284],
    ['laconic', '/ləˈkɒnɪk/', 'adjective', 'using very few words', 'স্বল্পভাষী', 'His laconic reply gave no hint of what he was really thinking.', ['terse', 'concise', 'brief'], 9, 'general', false, 285],
    ['magnanimous', '/mæɡˈnænɪməs/', 'adjective', 'generous or forgiving, especially toward a rival', 'উদার, মহানুভব', 'The winning captain was magnanimous in victory, praising the opposing team.', ['generous', 'gracious', 'big-hearted'], 9, 'general', false, 286],
    ['nefarious', '/nɪˈfeəriəs/', 'adjective', 'wicked or criminal', 'দুষ্ট, জঘন্য', "The film's plot revolves around a nefarious plan to control the water supply.", ['wicked', 'villainous', 'sinister'], 9, 'general', false, 287],
    ['obstinate', '/ˈɒbstɪnət/', 'adjective', "stubbornly refusing to change one's opinion or course of action", 'একগুঁয়ে, জেদি', 'Despite clear evidence, he remained obstinate in his original position.', ['stubborn', 'inflexible', 'headstrong'], 9, 'general', false, 288],
    ['paucity', '/ˈpɔːsəti/', 'noun', 'the presence of something in only small or insufficient quantities', 'স্বল্পতা, অভাব', 'A paucity of reliable data made the study difficult to complete.', ['scarcity', 'shortage', 'dearth'], 9, 'task1', false, 289],
    ['quixotic', '/kwɪkˈsɒtɪk/', 'adjective', 'exceedingly idealistic and unrealistic', 'অবাস্তব আদর্শবাদী', 'Critics dismissed the plan as a quixotic attempt to end poverty overnight.', ['idealistic', 'impractical', 'romantic'], 9, 'task2', false, 290],
    ['recalcitrant', '/rɪˈkælsɪtrənt/', 'adjective', 'having an obstinately uncooperative attitude', 'অবাধ্য, একগুঁয়ে', 'The committee struggled to reach an agreement with the recalcitrant delegate.', ['defiant', 'uncooperative', 'obstinate'], 9, 'general', false, 291],
];

/**
 * Pick 3 wrong-but-plausible MCQ distractor strings for $words[$i] — a
 * synonym drawn from each of 3 other words that (a) share the target's IELTS
 * band, widening to adjacent bands if the same-band pool is too thin, and
 * (b) don't themselves share a synonym with the target, so a distractor is
 * never a second correct answer in disguise. Replaces the old scheme where
 * every one of the 213 words used the exact same 3 filler strings
 * ("irrelevant", "temporary", "trivial") and only the correct answer varied
 * — a test-taker could pattern-match the quiz without knowing the word.
 *
 * @param  array<int, array{0:string,1:string,2:string,3:string,4:string,5:string,6:string[],7:int,8:?string,9:bool,10:int}> $words
 * @param  array<int, int[]> $bandIndex band => word indices in $words
 */
function pickMcqDistractors(int $i, array $words, array $bandIndex, string $correctAnswer): array
{
    $band       = $words[$i][7];
    $targetSyns = array_map('mb_strtolower', $words[$i][6]);
    $used       = [mb_strtolower($correctAnswer)];

    $bands = [$band];
    $reach = 1;
    $pool  = [];
    while (true) {
        $pool = [];
        foreach ($bands as $b) {
            foreach ($bandIndex[$b] ?? [] as $idx) {
                if ($idx === $i) {
                    continue;
                }
                $candSyns = array_map('mb_strtolower', $words[$idx][6]);
                if (array_intersect($targetSyns, $candSyns)) {
                    continue; // shares a meaning with the target — not a valid distractor
                }
                $pool[$idx] = $words[$idx][6];
            }
        }
        // Keep some slack beyond 3 so the de-dup step below has room to pick
        // a synonym string that isn't already used by another distractor.
        if (count($pool) >= 6 || $reach > 9) {
            break;
        }
        if (isset($bandIndex[$band - $reach])) {
            $bands[] = $band - $reach;
        }
        if (isset($bandIndex[$band + $reach])) {
            $bands[] = $band + $reach;
        }
        $reach++;
    }

    // Last-resort fallback: ignore the band restriction entirely (never
    // actually hit with a 213-word, 4-band dataset, but keeps this correct
    // if the catalog shrinks or bands become lopsided later).
    if (count($pool) < 3) {
        foreach ($words as $idx => $w) {
            if ($idx === $i || isset($pool[$idx])) {
                continue;
            }
            $candSyns = array_map('mb_strtolower', $w[6]);
            if (array_intersect($targetSyns, $candSyns)) {
                continue;
            }
            $pool[$idx] = $w[6];
        }
    }

    $poolIdx = array_keys($pool);
    shuffle($poolIdx);

    $distractors = [];
    foreach ($poolIdx as $idx) {
        if (count($distractors) >= 3) {
            break;
        }
        $candSyns = $pool[$idx];
        shuffle($candSyns);
        foreach ($candSyns as $syn) {
            $lower = mb_strtolower($syn);
            if (!in_array($lower, $used, true)) {
                $distractors[] = $syn;
                $used[] = $lower;
                break;
            }
        }
    }

    return $distractors;
}

$bandIndex = [];
foreach ($words as $idx => $w) {
    $bandIndex[$w[7]][] = $idx;
}

$slugCounts = [];
$wordIds = [];

foreach ($words as $i => [$headword, $ipa, $pos, $defEn, $defBn, $example, $synonyms, $band, $taskTag, $exclusive, $freq]) {
    $slug = slugify($headword);
    if (isset($slugCounts[$slug])) {
        $slugCounts[$slug]++;
        $slug .= '-' . $slugCounts[$slug];
    } else {
        $slugCounts[$slug] = 1;
    }

    $id = Db::insert(
        'INSERT INTO words (slug, headword, ipa, part_of_speech, definition_en, definition_bn,
            example_sentence, synonyms, ielts_band_level, task_tag, is_exclusive, frequency_rank, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, now())',
        [
            $slug, $headword, $ipa, $pos, $defEn, $defBn, $example,
            json_encode($synonyms, JSON_UNESCAPED_UNICODE),
            $band, $taskTag, $exclusive ? 1 : 0, $freq,
        ]
    );
    $wordIds[$headword] = $id;

    // One MCQ (synonym match) + one fill-in-the-blank per word. The MCQ's
    // correct answer is the word's first synonym; the 3 distractors are
    // real synonyms of other same-difficulty words, not static filler — see
    // pickMcqDistractors() above. Correct answer's position is randomised
    // so it isn't predictably first.
    $correctAnswer = $synonyms[0];
    $options = array_merge([$correctAnswer], pickMcqDistractors($i, $words, $bandIndex, $correctAnswer));
    shuffle($options);

    Db::insert(
        "INSERT INTO quizzes (word_id, quiz_type, question, options, correct_answer) VALUES (?, 'mcq', ?, ?, ?)",
        [
            $id,
            '"' . $headword . '" শব্দটির সবচেয়ে কাছাকাছি অর্থ কোনটি?',
            json_encode($options, JSON_UNESCAPED_UNICODE),
            $correctAnswer,
        ]
    );

    if (str_contains($example, $headword)) {
        Db::insert(
            "INSERT INTO quizzes (word_id, quiz_type, question, correct_answer) VALUES (?, 'fill_blank', ?, ?)",
            [$id, 'Fill in the blank: "' . str_replace($headword, '_____', $example) . '"', $headword]
        );
    }
}

// ── Guide library ─────────────────────────────────────────────────────────
// Author-written strategy notes — generic exam technique, not exam-leaked
// content, not copied from any prep book.
$guides = [
    [
        'Writing Task 2: the four-paragraph structure that actually scores',
        'writing_task2',
        'একটা predictable structure মেনে চললে Task 2-তে Task Response আর Coherence দুটোতেই স্কোর বাড়ে।',
        "IELTS Writing Task 2 rewards a predictable structure far more than a clever one — the examiner is scoring Task Response and Coherence & Cohesion against a checklist, not judging your essay for originality.\n\n## The four paragraphs\n\n- **Introduction (2-3 sentences):** paraphrase the question, then state your position clearly if it's an opinion essay.\n- **Body paragraph 1:** one main idea, one topic sentence, one concrete example. Do not merge two ideas into one paragraph — that is the single most common Coherence penalty.\n- **Body paragraph 2:** a second, distinct idea, same shape as the first.\n- **Conclusion (1-2 sentences):** restate your position in different words. Never introduce a new idea here.\n\n## Why this works\n\nA clear structure lets the examiner find your Task Response points quickly, which is exactly what the band descriptors reward. Save your best vocabulary for varying *how* you say things inside this structure, not for breaking the structure itself.",
        '6-9',
    ],
    [
        'Speaking Part 2: surviving the one-minute prep',
        'speaking',
        'এক মিনিটের প্রস্তুতিতে পুরো গল্প লিখতে যাবেন না — শুধু একটা কাঠামো তৈরি করুন।',
        "You get one minute to prepare a two-minute talk on a cue card. Trying to write full sentences in that minute is the most common reason candidates freeze halfway through.\n\n## What to do instead\n\n- Read the cue card's four bullet points as your outline — they already are one.\n- Jot down 4-6 single words or short phrases, one per bullet, not sentences.\n- Pick a real or invented specific detail (a name, a place, a rough date) for each point — specific detail is what separates Band 6 from Band 7+ here, not vocabulary.\n\n## While speaking\n\nIf you run out of things to say before two minutes, add a sentence about how you *felt* about the topic — feelings and opinions extend naturally and the examiner will not cut you off early just because you've technically covered the bullet points.",
        '6-9',
    ],
    [
        'Reading: why you should answer True/False/Not Given last',
        'reading',
        'True/False/Not Given প্রশ্নগুলো সবচেয়ে বেশি সময় নেয় — তাই এগুলো সবার শেষে answer করুন।',
        "True/False/Not Given (and Yes/No/Not Given) questions take longer per question than almost any other IELTS Reading question type, because 'Not Given' requires you to be certain the information genuinely is not in the passage — not just that you didn't find it.\n\n## A better order\n\n1. Answer every other question type in the section first — matching headings, multiple choice, sentence completion.\n2. Come back to True/False/Not Given last, when you already understand the passage's overall structure from doing the other questions.\n3. For each statement, find the exact sentence in the passage that addresses it. If you can't find one after a genuine search, it is Not Given — do not guess True or False out of frustration.\n\nThis ordering alone recovers several minutes for most candidates, which is often the difference between finishing the section and running out of time.",
        '6-9',
    ],
    [
        'Listening: the trap of the "corrected answer"',
        'listening',
        'স্পিকার প্রথমে একটা উত্তর বলে পরে নিজেই ঠিক করে — এটাই সবচেয়ে সাধারণ ফাঁদ।',
        "The single most common IELTS Listening trap is the self-correction: a speaker says one answer, then corrects themselves a few seconds later — \"the meeting's on Tuesday... actually, sorry, we moved it to Wednesday.\"\n\n## Why it catches people out\n\nCandidates who write down the first answer they hear and move on lose marks here constantly, because the recording only plays once and there's no way to go back.\n\n## What to listen for\n\n- Words that signal a correction: *actually, sorry, I mean, no wait, let me correct that*.\n- Write your first answer in pencil-lightly (mentally or literally) and stay alert until the speaker has clearly moved to the next point — a correction can come a full sentence later.\n- If two numbers or dates are mentioned close together, the second one is very often the actual answer.",
        '6-9',
    ],
    [
        'Building topic-specific vocabulary instead of random word lists',
        'vocabulary',
        'র্যান্ডম শব্দ মুখস্থ না করে, IELTS-এ বারবার আসা Topic ধরে শব্দ শিখুন — মনে রাখা সহজ হয়।',
        "Random vocabulary lists are hard to remember because the words have no relationship to each other. IELTS essay and speaking topics repeat across a fairly small set of themes — environment, education, technology, health, urbanisation, crime — and words cluster naturally within each one.\n\n## A better approach\n\n- When you learn a new word, ask which topic it belongs to (this app tags every word by its most common Task usage for exactly this reason).\n- Learn 3-4 words from the same topic together, in one sitting — they reinforce each other because you can immediately imagine using them in the same sentence.\n- Prioritise words that work as both nouns and other forms (*sustainable → sustainability*, *innovate → innovative → innovation*) — one root, several usable forms, less to memorise overall.\n\nBand 7+ vocabulary is really about precision within a topic, not sheer word count.",
        '6-9',
    ],
    [
        'Why "big words" can lower your Writing score',
        'writing_task2',
        'সবচেয়ে কঠিন শব্দটা ব্যবহার করাই সবসময় ভালো স্ট্র্যাটেজি না — ভুল প্রয়োগ Lexical Resource স্কোর কমিয়ে দেয়।',
        "A common mistake is reaching for the most impressive-sounding word available, on the theory that harder vocabulary always scores higher. It does not — the Lexical Resource band descriptor explicitly penalises *unnatural* or *inaccurate* word choice, even when the word itself is advanced.\n\n## What actually gets rewarded\n\n- Using a Band 7 word correctly beats using a Band 9 word incorrectly, every time.\n- If you are not sure a word fits the exact context, use a simpler word you are certain about instead.\n- Collocations matter as much as individual words: *make a decision*, not *do a decision*. Learning correct collocations is often more valuable than learning more standalone words.\n\nThe safest way to raise Lexical Resource is a small set of advanced words you have used correctly many times before the exam, not a new word you tried for the first time in the test itself.",
        '6-9',
    ],
    [
        'Writing Task 1: describing a trend without just listing numbers',
        'writing_task1',
        'শুধু সংখ্যা সাজিয়ে দিলে ভালো স্কোর আসে না — overall trend আগে বলুন, তারপর group করে data দিন।',
        "Academic Task 1 (a line graph, bar chart, table, or process diagram) rewards *describing* the data, not transcribing it. A response that just lists every number in order, in the order they appear on the chart, caps out around Band 5-6 no matter how accurate the numbers are — Task Achievement wants an overview and grouped comparisons, not a running commentary.\n\n## The shape that scores\n\n- **Introduction (1 sentence):** paraphrase the chart's title — what it shows, over what period, in what units.\n- **Overview (1-2 sentences):** the 2-3 biggest patterns, with no specific numbers at all. This paragraph is graded separately and is worth doing even if the rest of the response runs short on time.\n- **Body paragraph 1:** group the categories that behave similarly (e.g. everything that rose) and support with a small number of well-chosen figures — not every figure available.\n- **Body paragraph 2:** the categories that behave differently (fell, stayed flat, fluctuated), same approach.\n\n## Language for trends, not just facts\n\nVary the verb, not just the number: *rose sharply, climbed steadily, dipped slightly, remained stable, fluctuated* — each implies a different shape of change, so picking the right one does real descriptive work instead of decorating a plain sentence. Round awkward figures (*just under a third*, *roughly double*) rather than copying every decimal point; precision to one decimal place rarely earns extra marks and often costs time better spent on the overview.\n\n## A common trap\n\nDon't explain *why* the data changed unless the task explicitly asks (process diagrams are the exception — there, explaining each step's cause and effect is the task). For a graph or chart, speculation about causes is off-topic and doesn't help Task Achievement at all.",
        '6-9',
    ],
];

foreach ($guides as [$title, $category, $excerpt, $bodyMd, $bandRelevance]) {
    $slug = slugify($title);
    Db::insert(
        'INSERT INTO guides (slug, title, category, excerpt, body_md, band_relevance, is_published, published_at, created_at)
         VALUES (?, ?, ?, ?, ?, ?, 1, now(), now())',
        [$slug, $title, $category, $excerpt, $bodyMd, $bandRelevance]
    );
}

out('  ' . count($words) . ' words, ' . count($guides) . ' guides seeded.');
