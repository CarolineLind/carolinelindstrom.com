/* --------------------------------------------------
 * ------------------ THREE PARTS -------------------
 * -------------------------------------------------- */

/*
The parts of three.js the laptop on "Om mig" uses (assets/js/about-skills.js).
build-three.sh bundles only these, so everything else in three.js is left out
of the file the site loads. Add a name here when the laptop needs a new part,
then run the script again.
Why three.js and why trimmed: docs/decisions/0014-about-skills.md
*/
export {
	ACESFilmicToneMapping,
	AmbientLight,
	BoxGeometry,
	CanvasTexture,
	CircleGeometry,
	Color,
	CylinderGeometry,
	DirectionalLight,
	DoubleSide,
	ExtrudeGeometry,
	Group,
	InstancedMesh,
	Matrix4,
	Mesh,
	MeshBasicMaterial,
	MeshPhysicalMaterial,
	MeshStandardMaterial,
	PerspectiveCamera,
	PlaneGeometry,
	PMREMGenerator,
	Quaternion,
	Raycaster,
	SRGBColorSpace,
	Scene,
	Shape,
	ShapeGeometry,
	TextureLoader,
	Vector2,
	Vector3,
	WebGLRenderer,
} from 'three';
