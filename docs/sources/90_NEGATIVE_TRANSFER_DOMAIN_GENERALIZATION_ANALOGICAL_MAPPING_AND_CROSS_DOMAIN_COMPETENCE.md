# Research 90 — Negative Transfer, Domain Generalization, Analogical Mapping & Cross-Domain Competence

**Purpose:** scientific grounding for AL-AR04-391.  
**Status:** curated research dossier. These sources motivate explicit source/target contracts, mapping evaluation, negative-transfer detection and bounded generalization. They do not establish a universal transferability metric.

## 1. Negative transfer: why reuse can make performance worse

Zhang, W., Deng, L., Zhang, L. & Wu, D. (2022). *A Survey on Negative Transfer*. IEEE/CAA Journal of Automatica Sinica.
- https://www.ieee-jas.net/en/article/doi/10.1109/JAS.2022.106004
- https://arxiv.org/abs/2009.00909

The survey defines negative transfer as using source-domain knowledge in a way that reduces target-domain learning performance. It discusses domain divergence, source and target data quality, unsuitable transfer algorithms and the need to decide what, how and when to transfer. It reviews domain similarity estimation, safe transfer and negative-transfer mitigation.

**AL-391 implication:** preserve negative transfer as an explicit outcome; require source/target task contracts and baseline evidence; do not infer positive transfer from source success or similarity.

## 2. Domain generalization and out-of-distribution evaluation

Zhou, K., Liu, Z., Qiao, Y., Xiang, T. & Loy, C. C. (2023). *Domain Generalization: A Survey*. IEEE Transactions on Pattern Analysis and Machine Intelligence, 45(4), 4396–4415.
- https://pubmed.ncbi.nlm.nih.gov/35914036/
- https://doi.org/10.1109/TPAMI.2022.3195549
- https://arxiv.org/abs/2103.02503

The survey formalizes domain generalization and relates it to domain adaptation and transfer learning. It highlights the difficulty of generalizing beyond the source distribution and reviews approaches such as domain alignment, meta-learning, augmentation and ensembles.

**AL-391 implication:** a claim about unseen target domains must identify whether target data were used during adaptation, calibration or model development. "Generalizes" must be bounded by the actual held-out domain/task/environment evidence.

## 3. Generalizing to unseen domains

Wang, J., Lan, C., Liu, C., Ouyang, Y. & Qin, T. (2021). *Generalizing to Unseen Domains: A Survey on Domain Generalization*. IJCAI 2021, 4627–4635.
- https://www.ijcai.org/proceedings/2021/628
- https://doi.org/10.24963/ijcai.2021/628

The survey describes domain generalization as learning from one or several related source domains and evaluating on an unseen test domain. It provides a useful distinction between source-domain learning and claims about an unseen target.

**AL-391 implication:** record source-domain exposure and target holdout explicitly; do not treat a target domain used during tuning as unseen.

## 4. Structure-mapping theory and analogical inference

Gentner, D. (1983). *Structure-Mapping: A Theoretical Framework for Analogy*. Cognitive Science, 7(2), 155–170.
- https://groups.psych.northwestern.edu/gentner/papers/Gentner83.pdf

Gentner's account emphasizes systematic correspondences between relational structures rather than isolated surface similarities.

Gentner, D. (2002). *Analogical Mapping*.
- https://groups.psych.northwestern.edu/gentner/papers/Gentner02a.pdf

The mapping process aligns source and target representations, projects candidate inferences, evaluates the match and may re-represent the analogs or abstract common structure.

**AL-391 implication:** a mapping candidate must identify relations, role bindings, unmatched elements and projected inferences; evaluation must check structural consistency and target contradictions. Analogy is not identity or proof of causation.

## 5. Analogy and relational reasoning

Holyoak, K. J. (2012). *Analogy and Relational Reasoning*. In The Oxford Handbook of Thinking and Reasoning.
- https://reasoninglab.psych.ucla.edu/wp-content/uploads/sites/273/2021/04/Holyoak_2012.pdf

The chapter describes analogy as structured comparison and relational reasoning, involving retrieval, representation, role alignment, inference and learning of abstract schemas. Empirical analogies are guided by causal knowledge of how the source operates.

**AL-391 implication:** the system must preserve the difference between role correspondence, relational structure and causal knowledge. A useful mapping still requires target validation.

## 6. Analogical reasoning: philosophical and computational accounts

*Analogy and Analogical Reasoning*, Stanford Encyclopedia of Philosophy.
- https://plato.stanford.edu/entries/reasoning-analogy/

The entry surveys major approaches to analogical inference and discusses limitations of overall similarity as a guide to plausibility. Structural, semantic and pragmatic constraints all influence mapping.

**AL-391 implication:** raw similarity cannot be a sufficient transfer warrant. Mapping plausibility must be checked against target structure, background knowledge and intended use.

## 7. Transfer learning and analogical inference comparison

*Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications* (2023), Algorithms 16(3), 146.
- https://www.mdpi.com/1999-4893/16/3/146
- https://doi.org/10.3390/a16030146

The paper compares transfer learning and analogical inference and describes retrieval, mapping and evaluation as core processes in analogical inference. It emphasizes that representational and inference choices matter.

**AL-391 implication:** transfer learning and analogical inference are related but not identical. A transfer audit should identify the exact object and process, not use "transfer" as a vague umbrella.

## 8. Heterogeneous transfer and semantic mismatch

*A Survey on Heterogeneous Transfer Learning* (2017).
- https://link.springer.com/article/10.1186/s40537-017-0089-0

The survey discusses transfer across different feature spaces and representations, and notes that negative transfer can occur when source and target domains are weakly related.

**AL-391 implication:** representation alignment requires explicit semantic mappings; different feature spaces, ontologies or measurement systems cannot be treated as equivalent merely because a transformation exists.

## 9. Synthesis: supported principles and unsupported claims

Research motivates:
- explicit source and target domain/task definitions;
- separate identification of what, how and when to transfer;
- recognition and retention of negative transfer;
- strict separation of source evidence and target validation;
- structural and relational mapping rather than surface resemblance;
- explicit target holdouts and evaluation boundaries;
- distinction between transfer learning, domain adaptation, domain generalization and analogy;
- evidence-bounded claims with abstention when mapping or target evidence is inadequate.

Research does **not** establish that:
- one domain similarity score guarantees safe transfer;
- an analogy proves a causal mechanism;
- success on several source domains guarantees unseen-domain competence;
- a target adaptation score proves independent generalization;
- a source algorithm retains its validity under changed units, constraints, objectives or authority;
- a transferred skill automatically composes safely with other skills;
- an audit verdict itself creates or proves a new capability.

## 10. Open research questions

1. How should competence be decomposed into transferable atoms without destroying meaningful interactions among them?
2. Which mapping representations best preserve procedural, relational and semantic constraints across heterogeneous domains?
3. How can negative transfer be attributed when the source knowledge interacts with target-specific changes?
4. What evidence is sufficient to distinguish target-specific adaptation from genuine domain generalization?
5. How should uncertainty about unobserved assumptions propagate through a multi-stage transfer chain?
6. How can a system preserve a useful analogy while preventing its projected inferences from becoming canonical facts?
7. How should transfer evidence decay when either domain, task, policy or operating environment evolves?
8. How can multiple individually valid transferred capabilities be composed without assuming compositional validity?
