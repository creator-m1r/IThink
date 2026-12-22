<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.43 — content-bound reproducibility certificate for AL-186.42.
 *
 * The certificate records exact source bytes-as-structured-data, the
 * generated rational witness, independent verification, engine versions,
 * explicit caller-supplied execution context, and optional archive linkage.
 * Hash integrity is not producer authenticity or trusted time.
 */
final class ExactRationalWitnessReproducibilityCertificate
{
    public const VERSION='AL-186.43-PHP-0.1.0';
    private ExactRationalNegativeQuadraticWitnessGenerator $generator;
    private ExactRationalQuadraticWitnessVerifier $verifier;

    public function __construct(
        ?ExactRationalNegativeQuadraticWitnessGenerator $generator=null,
        ?ExactRationalQuadraticWitnessVerifier $verifier=null
    ) {
        $this->generator=$generator??new ExactRationalNegativeQuadraticWitnessGenerator();
        $this->verifier=$verifier??new ExactRationalQuadraticWitnessVerifier();
    }

    public function create(
        array $sourceInput,
        array $generatorReport,
        array $verificationReport,
        array $executionContext=[],
        ?array $archiveBinding=null
    ):array {
        try {
            $matrix=$sourceInput['matrix']??null;
            if(!is_array($matrix)||!array_is_list($matrix)||$matrix===[])return $this->failure('INVALID_INPUT','SOURCE_MATRIX_REQUIRED');
            $json=$this->canonicalJson($sourceInput);
            $semanticMatrix=$this->canonicalMatrix($matrix);
            $semanticJson=$this->canonicalJson($semanticMatrix);
            $sourceHash=hash('sha256',$json);
            $semanticHash=hash('sha256',$semanticJson);

            if(($generatorReport['status']??null)!=='NEGATIVE_QUADRATIC_WITNESS_FOUND'
                ||($generatorReport['witness_found']??false)!==true
                ||!isset($generatorReport['witness']['coordinates'])) {
                return $this->failure('REJECTED','GENERATOR_REPORT_HAS_NO_NEGATIVE_WITNESS');
            }
            if(($verificationReport['status']??null)!=='VERIFIED'
                ||($verificationReport['valid_negative_witness']??false)!==true) {
                return $this->failure('REJECTED','INDEPENDENT_VERIFICATION_NOT_VERIFIED');
            }
            $fresh=$this->verifier->verify($sourceInput,$generatorReport);
            if(($fresh['status']??null)!=='VERIFIED')return $this->failure('REJECTED','FRESH_INDEPENDENT_VERIFICATION_FAILED');
            if($this->canonicalJson($fresh['exact_quadratic_form_value'])
                !==$this->canonicalJson($generatorReport['witness']['quadratic_form_value']??null)) {
                return $this->failure('REJECTED','GENERATOR_QUADRATIC_VALUE_MISMATCH');
            }

            $this->canonicalJson($executionContext);
            if($archiveBinding!==null){
                if(!is_string($archiveBinding['archive_id']??null)||trim($archiveBinding['archive_id'])==='')
                    return $this->failure('INVALID_INPUT','ARCHIVE_ID_REQUIRED');
                if(!is_string($archiveBinding['artifact_id']??null)||trim($archiveBinding['artifact_id'])==='')
                    return $this->failure('INVALID_INPUT','ARCHIVE_ARTIFACT_ID_REQUIRED');
                $this->canonicalJson($archiveBinding);
            }

            $payload=[
                'schema_id'=>'ithink.exact-rational-witness-reproducibility-certificate',
                'schema_version'=>'1.0.0',
                'certificate_version'=>self::VERSION,
                'created_claim'=>'CALLER_REPORTED_CREATION_CONTEXT',
                'source'=>[
                    'input_payload'=>$sourceInput,
                    'canonical_input_sha256'=>$sourceHash,
                    'canonical_matrix_semantic_sha256'=>$semanticHash,
                    'matrix_dimension'=>count($matrix),
                ],
                'witness'=>[
                    'coordinates'=>$generatorReport['witness']['coordinates'],
                    'quadratic_form_value'=>$fresh['exact_quadratic_form_value'],
                    'witness_kind'=>$generatorReport['witness_kind']??'UNSPECIFIED',
                ],
                'provenance'=>[
                    'generator_version'=>$generatorReport['generator_version']??'UNSPECIFIED',
                    'verifier_version'=>$fresh['verifier_version']??'UNSPECIFIED',
                    'generator_report_sha256'=>hash('sha256',$this->canonicalJson($generatorReport)),
                    'verification_report_sha256'=>hash('sha256',$this->canonicalJson($fresh)),
                    'execution_context'=>$executionContext,
                    'archive_binding'=>$archiveBinding,
                ],
                'assurance'=>[
                    'source_hash_recomputed'=>true,
                    'witness_reverified_against_original_matrix'=>true,
                    'quadratic_form_exactly_negative'=>true,
                    'generator_report_alone_trusted'=>false,
                    'archive_storage_integrity_verified'=>false,
                    'producer_authenticity_proven'=>false,
                    'trusted_timestamp_proven'=>false,
                    'scientific_truth_established'=>false,
                    'analysis_authorized'=>false,
                    'human_review_required'=>true,
                ],
            ];
            $certificateHash=hash('sha256',$this->canonicalJson($payload));
            $payload['certificate_sha256']=$certificateHash;
            $payload['certificate_id']='rwrc-'.substr($certificateHash,0,24);
            return ['status'=>'CREATED','certificate'=>$payload,'certificate_integrity_sha256'=>$certificateHash];
        } catch(\Throwable $e) {
            return $this->failure('UNKNOWN','CERTIFICATE_CREATION_FAILED',$e->getMessage());
        }
    }

    public function verify(array $sourceInput,array $certificate):array
    {
        try {
            $payload=$certificate;
            unset($payload['certificate_sha256'],$payload['certificate_id']);
            $expected=hash('sha256',$this->canonicalJson($payload));
            $stored=$certificate['certificate_sha256']??null;
            if(!is_string($stored)||!hash_equals($expected,$stored))
                return $this->verificationResult('REJECTED','CERTIFICATE_HASH_MISMATCH');
            if(($certificate['schema_id']??null)!=='ithink.exact-rational-witness-reproducibility-certificate')
                return $this->verificationResult('REJECTED','CERTIFICATE_SCHEMA_MISMATCH');
            $storedInput=$certificate['source']['input_payload']??null;
            if(!is_array($storedInput))return $this->verificationResult('REJECTED','SOURCE_INPUT_MISSING');
            if($this->canonicalJson($sourceInput)!==$this->canonicalJson($storedInput))
                return $this->verificationResult('REJECTED','SUPPLIED_SOURCE_INPUT_DIFFERS');
            $sourceHash=hash('sha256',$this->canonicalJson($sourceInput));
            if(!hash_equals((string)($certificate['source']['canonical_input_sha256']??''),$sourceHash))
                return $this->verificationResult('REJECTED','SOURCE_INPUT_HASH_MISMATCH');
            $semanticHash=hash('sha256',$this->canonicalJson($this->canonicalMatrix($sourceInput['matrix']??[])));
            if(!hash_equals((string)($certificate['source']['canonical_matrix_semantic_sha256']??''),$semanticHash))
                return $this->verificationResult('REJECTED','MATRIX_SEMANTIC_HASH_MISMATCH');
            $candidate=['witness'=>['coordinates'=>$certificate['witness']['coordinates']??null]];
            $check=$this->verifier->verify($sourceInput,$candidate);
            if(($check['status']??null)!=='VERIFIED')
                return $this->verificationResult('REJECTED','INDEPENDENT_WITNESS_VERIFICATION_FAILED',$check);
            if($this->canonicalJson($check['exact_quadratic_form_value'])
                !==$this->canonicalJson($certificate['witness']['quadratic_form_value']??null))
                return $this->verificationResult('REJECTED','CERTIFIED_QUADRATIC_VALUE_MISMATCH',$check);
            $expectedId='rwrc-'.substr($expected,0,24);
            if(($certificate['certificate_id']??null)!==$expectedId)
                return $this->verificationResult('REJECTED','CERTIFICATE_ID_MISMATCH');
            return [
                'status'=>'VERIFIED','certificate_integrity_valid'=>true,
                'source_input_exactly_bound'=>true,'source_matrix_semantically_bound'=>true,
                'negative_witness_independently_verified'=>true,
                'exact_quadratic_form_value'=>$check['exact_quadratic_form_value'],
                'certificate_hash'=>$expected,'producer_authenticity_proven'=>false,
                'trusted_timestamp_proven'=>false,'archive_storage_integrity_verified'=>false,
                'scientific_truth_established'=>false,'analysis_authorized'=>false,
                'human_review_required'=>true,
            ];
        } catch(\Throwable $e) {
            return $this->verificationResult('UNKNOWN','CERTIFICATE_VERIFICATION_FAILED',['detail'=>$e->getMessage()]);
        }
    }

    public function replay(array $sourceInput,array $certificate):array
    {
        $integrity=$this->verify($sourceInput,$certificate);
        if(($integrity['status']??null)!=='VERIFIED')
            return ['status'=>'REJECTED','certificate_verification'=>$integrity,'replay_performed'=>false];
        try {
            $replayed=$this->generator->generate($sourceInput);
            $replayedStatus=$replayed['status']??'UNKNOWN';
            if($replayedStatus==='UNKNOWN')return ['status'=>'REPLAY_UNKNOWN','certificate_verification'=>$integrity,
                'replay_performed'=>true,'replayed_generator_status'=>$replayedStatus,
                'original_certificate_preserved'=>true,'analysis_authorized'=>false,'human_review_required'=>true];
            if($replayedStatus==='INVALID_INPUT')return ['status'=>'REPLAY_FAILED','certificate_verification'=>$integrity,
                'replay_performed'=>true,'replayed_generator_status'=>$replayedStatus,
                'original_certificate_preserved'=>true,'analysis_authorized'=>false,'human_review_required'=>true];
            if($replayedStatus==='NO_NEGATIVE_WITNESS_FOUND')
                return ['status'=>'REPLAY_NO_WITNESS','certificate_verification'=>$integrity,
                    'replay_performed'=>true,'replayed_generator_status'=>$replayedStatus,
                    'original_certificate_preserved'=>true];
            if($replayedStatus!=='NEGATIVE_QUADRATIC_WITNESS_FOUND')return ['status'=>'REPLAY_FAILED',
                'certificate_verification'=>$integrity,'replay_performed'=>true,
                'replayed_generator_status'=>$replayedStatus,'original_certificate_preserved'=>true];
            $fresh=$this->verifier->verify($sourceInput,$replayed);
            if(($fresh['status']??null)!=='VERIFIED')
                return ['status'=>'REPLAY_VERIFICATION_FAILED','certificate_verification'=>$integrity,
                    'replay_performed'=>true,'replayed_verification'=>$fresh];
            $sameCoordinates=$this->canonicalJson($replayed['witness']['coordinates'])
                ===$this->canonicalJson($certificate['witness']['coordinates']??null);
            $sameValue=$this->canonicalJson($fresh['exact_quadratic_form_value'])
                ===$this->canonicalJson($certificate['witness']['quadratic_form_value']??null);
            return [
                'status'=>($sameCoordinates&&$sameValue)?'EXACT_REPLAY_MATCH':'VALID_WITNESS_DIFFERENT',
                'certificate_verification'=>$integrity,'replay_performed'=>true,
                'replayed_witness_independently_verified'=>true,
                'coordinates_match'=>$sameCoordinates,'quadratic_value_matches'=>$sameValue,
                'replayed_witness'=>['coordinates'=>$replayed['witness']['coordinates'],
                    'quadratic_form_value'=>$fresh['exact_quadratic_form_value']],
                'original_certificate_preserved'=>true,'analysis_authorized'=>false,
                'human_review_required'=>true,
            ];
        } catch(\Throwable $e) {
            return ['status'=>'REPLAY_UNKNOWN','replay_performed'=>true,'issue'=>$e->getMessage(),
                'original_certificate_preserved'=>true,'analysis_authorized'=>false,'human_review_required'=>true];
        }
    }

    private function canonicalMatrix(array $matrix):array
    {
        $out=[];
        foreach($matrix as $i=>$row){
            if(!is_array($row)||!array_is_list($row))throw new \InvalidArgumentException('Matrix rows must be lists');
            foreach($row as $j=>$entry){
                if(is_int($entry)){$n=$entry;$d=1;}
                elseif(is_array($entry)&&is_int($entry['numerator']??null)&&is_int($entry['denominator']??null)){
                    $n=$entry['numerator'];$d=$entry['denominator'];
                } else throw new \InvalidArgumentException('Matrix entry is not exact rational');
                if($n===PHP_INT_MIN||$d===PHP_INT_MIN||$d===0)throw new \OverflowException('Unsafe rational');
                if($d<0){$n=-$n;$d=-$d;}
                $g=$this->gcd(abs($n),$d);
                $out[$i][$j]=['numerator'=>intdiv($n,$g),'denominator'=>intdiv($d,$g)];
            }
        }
        return $out;
    }

    private function gcd(int $a,int $b):int
    {
        while($b!==0){$t=$a%$b;$a=$b;$b=$t;}return max(1,$a);
    }
    private function canonicalJson(mixed $value):string
    {
        $normalized=$this->canonicalize($value);
        return json_encode($normalized,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|
            JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);
    }
    private function canonicalize(mixed $value):mixed
    {
        if(is_object($value)){
            $value=get_object_vars($value);
            ksort($value,SORT_STRING);
            foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);
            return (object)$value;
        }
        if(!is_array($value))return $value;
        if(array_is_list($value))return array_map(fn($v)=>$this->canonicalize($v),$value);
        ksort($value,SORT_STRING);
        foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);
        return $value;
    }
    private function failure(string $status,string $code,string $detail=''):array
    {
        return ['status'=>$status,'certificate'=>null,'issue'=>['code'=>$code,'detail'=>$detail],
            'analysis_authorized'=>false,'human_review_required'=>true];
    }
    private function verificationResult(string $status,string $code,mixed $detail=null):array
    {
        return ['status'=>$status,'certificate_integrity_valid'=>false,
            'negative_witness_independently_verified'=>false,
            'issue'=>['code'=>$code,'detail'=>$detail],
            'analysis_authorized'=>false,'human_review_required'=>true];
    }
}
