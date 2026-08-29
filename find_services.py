import json
with open('/home/iftikhar/.gemini/antigravity-ide/brain/161ae9cf-326a-439b-8009-b179385fb0f7/.system_generated/logs/transcript_full.jsonl') as f:
    for line in f:
        data = json.loads(line)
        if 'tool_calls' in data:
            for tc in data['tool_calls']:
                if tc['name'] == 'write_to_file' or tc['name'] == 'multi_replace_file_content':
                    args = tc.get('args', {})
                    if 'home.blade.php' in str(args):
                        print(f"--- Step {data.get('step_index')} ---")
                        if 'CodeContent' in args:
                            if 'id="services"' in args['CodeContent']:
                                print("Found in write_to_file")
                                with open('/home/iftikhar/www/drive_clear/scratch_services.html', 'w') as out:
                                    out.write(args['CodeContent'])
                        if 'ReplacementChunks' in args:
                            try:
                                chunks = json.loads(args['ReplacementChunks'])
                                for c in chunks:
                                    if 'id="services"' in c.get('TargetContent', '') or 'id="services"' in c.get('ReplacementContent', ''):
                                        print("Found in replace!")
                            except:
                                pass
